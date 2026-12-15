<?php
/**
 * 维护镜像更新状态:
 * - pull/rebuild 成功后,把主缓存已有项和补充缓存的 local/remote 回写为当前 RepoDigest;
 * - --scan 独立复查全部当前容器镜像,结果写 /tmp 补充缓存。
 *
 * 主缓存由 webGui dockerupdate 定时任务维护;补充缓存由 api.php 后台扫描,
 * 成功项每天复查、失败项 5 分钟后重试,避免 HTTP 轮询同步等待 Registry。
 * 单个镜像查询失败不影响其他镜像;无远端 digest 时不判定有无更新。
 *
 * 用法: php update-status.php <stack_dir>     — compose.manager 栈(pull/rebuild 后)
 *       php update-status.php --image <ref>   — 单镜像容器更新后
 *       php update-status.php --compose <project> <working_dir> <config_file>...
 *                                               — 外部 Compose,保留项目与多配置文件参数
 *       php update-status.php --scan [--after UNIX_TS] [--force]
 *                                               — 独立复查全部当前镜像;after 之前的缓存项绕过常规 TTL;
 *                                               force 绕过所有 TTL,并写入可供 App 附着的扫描进度
 * 无参数 / 无镜像 → 静默 exit 0;主缓存缺失或损坏时仍同步补充缓存(绝不影响主流程)
 */

if (PHP_SAPI !== 'cli' || $argc < 2) {
    exit(0);
}

$statusFile = '/var/lib/docker/unraid-update-status.json';
$extraStatusFile = '/tmp/unraid-mobile-update-status.json';
$scanLockFile = '/tmp/unraid-mobile-update-scan.lock';
$scanStatusFile = '/tmp/unraid-mobile-update-scan-status.json';
const SCAN_SUCCESS_TTL = 86400;
const SCAN_RETRY_TTL = 300;

function syncExtraImageUpdates(string $extraStatusFile, string $lockFile, array $digests): void
{
    if ($digests === []) {
        return;
    }
    $lock = @fopen($lockFile, 'c');
    if ($lock === false || !@flock($lock, LOCK_EX)) {
        if (is_resource($lock)) {
            @fclose($lock);
        }
        return;
    }

    try {
        $extra = json_decode((string) @file_get_contents($extraStatusFile), true);
        $extra = is_array($extra) ? $extra : [];
        foreach ($digests as $image => $digest) {
            $extra[$image] = [
                'local' => $digest,
                'remote' => $digest,
                'status' => 'undef',
                'checkedAt' => time(),
            ];
        }
        ksort($extra);
        $tmp = $extraStatusFile . '.tmp-' . getmypid();
        if (@file_put_contents($tmp, json_encode($extra, JSON_PRETTY_PRINT)) !== false) {
            @rename($tmp, $extraStatusFile);
        } else {
            @unlink($tmp);
        }
    } finally {
        @flock($lock, LOCK_UN);
        @fclose($lock);
    }
}

function writeImageScanStatus(string $path, array $status): void
{
    if ($path === '') {
        return;
    }
    $json = json_encode($status, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json === false) {
        return;
    }
    $tmp = $path . '.tmp-' . getmypid();
    if (@file_put_contents($tmp, $json, LOCK_EX) !== false) {
        @chmod($tmp, 0600);
        @rename($tmp, $path);
    } else {
        @unlink($tmp);
    }
}

/** 把 buildx/Registry 错误归一为稳定原因码；detail 只作诊断，不作为 App 文案依据。 */
function classifyImageUpdateFailure(int $exitCode, string $error, bool $invalidManifest = false): array
{
    $normalized = strtolower(trim($error));
    $reason = 'unknown';
    if ($invalidManifest) {
        $reason = 'invalidResponse';
    } elseif ($exitCode === 124 || preg_match('/(?:i\/o |tls handshake |context deadline )?timeout|timed out|deadline exceeded/', $normalized)) {
        $reason = 'timeout';
    } elseif (str_contains($normalized, 'toomanyrequests') || str_contains($normalized, 'too many requests')
        || str_contains($normalized, 'rate limit') || preg_match('/\b429\b/', $normalized)) {
        $reason = 'rateLimited';
    } elseif (str_contains($normalized, 'manifest unknown') || str_contains($normalized, 'not found')
        || str_contains($normalized, 'no such manifest') || str_contains($normalized, 'does not exist')
        || preg_match('/\b404\b/', $normalized)) {
        $reason = 'notFound';
    } elseif (str_contains($normalized, 'unauthorized') || str_contains($normalized, 'authentication required')
        || str_contains($normalized, 'authorization failed') || str_contains($normalized, 'access denied')
        || str_contains($normalized, 'forbidden') || preg_match('/\b40[13]\b/', $normalized)) {
        $reason = 'unauthorized';
    } elseif (str_contains($normalized, 'no such host') || str_contains($normalized, 'network is unreachable')
        || str_contains($normalized, 'connection refused') || str_contains($normalized, 'connection reset')
        || str_contains($normalized, 'temporary failure') || str_contains($normalized, 'proxyconnect')
        || str_contains($normalized, 'tls') || str_contains($normalized, 'certificate')
        || str_contains($normalized, 'dns') || str_contains($normalized, 'eof')) {
        $reason = 'network';
    }
    // 控制字符与多行日志不进 UI；保留末尾错误通常比命令前缀更有用。
    $detail = preg_replace('/[\x00-\x1F\x7F]+/', ' ', trim($error)) ?? '';
    $detail = trim((string) preg_replace('/\s+/', ' ', $detail));
    if (function_exists('mb_substr')) {
        $detail = mb_substr($detail, -500);
    } else {
        $detail = substr($detail, -500);
    }
    return ['reason' => $reason, 'detail' => $detail === '' ? null : $detail];
}

function scanImageUpdates(
    string $extraStatusFile,
    string $lockFile,
    int $refreshIfCheckedBefore = 0,
    string $statusFile = ''
): void {
    $lock = @fopen($lockFile, 'c');
    if ($lock === false || !@flock($lock, LOCK_EX | LOCK_NB)) {
        if (is_resource($lock)) {
            @fclose($lock);
        }
        return;
    }

    try {
        $previous = json_decode((string) @file_get_contents($extraStatusFile), true);
        $previous = is_array($previous) ? $previous : [];
        $lines = [];
        @exec('/usr/bin/docker ps -a --format ' . escapeshellarg('{{.Image}}') . ' 2>/dev/null', $lines);
        $targets = [];
        foreach ($lines as $line) {
            $image = trim($line);
            if ($image === '' || str_starts_with($image, 'sha256:')) {
                continue;
            }
            // 纯十六进制镜像 ID 没有可查询的仓库/tag。
            if (preg_match('/^[a-f0-9]{12,64}$/i', $image)) {
                continue;
            }
            $key = str_contains($image, ':') ? $image : $image . ':latest';
            if (!str_contains($key, '/')) {
                $key = 'library/' . $key;
            }
            $targets[$key] = true;
        }

        $total = count($targets);
        $completed = 0;
        $failed = 0;
        $localOnly = 0;
        $unverified = [];
        $startedAt = time();
        writeImageScanStatus($statusFile, [
            'running' => true, 'startedAt' => $startedAt, 'finishedAt' => null,
            'lastCheckedAt' => null, 'completed' => 0, 'total' => $total,
            'failed' => 0, 'localOnly' => 0, 'unverified' => [], 'lastError' => null,
        ]);

        $extra = [];
        foreach (array_keys($targets) as $image) {
            $old = is_array($previous[$image] ?? null) ? $previous[$image] : null;
            $oldRemote = $old !== null && is_string($old['remote'] ?? null) && $old['remote'] !== ''
                ? $old['remote']
                : null;
            $needsRetry = ($old['status'] ?? null) !== 'local'
                && ($oldRemote === null || ($old['status'] ?? null) === 'stale');
            $ttl = $needsRetry ? SCAN_RETRY_TTL : SCAN_SUCCESS_TTL;
            $checkedAt = $old !== null && is_int($old['checkedAt'] ?? null) ? $old['checkedAt'] : 0;
            // 主缓存整体重写后，较早的补充缓存项必须重新查远端；否则常规 24h TTL
            // 会让主缓存里的旧 remote 再次覆盖刚更新完的镜像，更新徽章反复出现。
            if ($old !== null && $checkedAt >= $refreshIfCheckedBefore
                && $checkedAt > 0 && time() - $checkedAt < $ttl) {
                $extra[$image] = $old;
                $oldReason = is_string($old['reason'] ?? null) ? $old['reason'] : null;
                if (($old['status'] ?? null) === 'local' || $oldReason === 'local') {
                    $localOnly++;
                } elseif (($old['status'] ?? null) === 'stale' || $oldRemote === null) {
                    $failed++;
                }
                if ($oldReason !== null) {
                    $unverified[] = [
                        'image' => $image,
                        'reason' => $oldReason,
                        'detail' => is_string($old['detail'] ?? null) ? $old['detail'] : null,
                    ];
                }
                $completed++;
                writeImageScanStatus($statusFile, [
                    'running' => true, 'startedAt' => $startedAt, 'finishedAt' => null,
                    'lastCheckedAt' => null, 'completed' => $completed, 'total' => $total,
                    'failed' => $failed, 'localOnly' => $localOnly,
                    'unverified' => $unverified, 'lastError' => null,
                ]);
                continue;
            }

            // 没有 RepoDigests 且没有历史远端结果的镜像通常是本机构建且从未推送，
            // 不应访问 Registry，也不计入“检查失败”。
            $inspectOut = [];
            $inspectCode = 0;
            @exec(
                '/usr/bin/docker image inspect ' . escapeshellarg($image)
                . " --format '{{json .RepoDigests}}' 2>/dev/null",
                $inspectOut,
                $inspectCode
            );
            $repoDigests = json_decode(trim(implode("\n", $inspectOut)), true);
            if ($oldRemote === null && $inspectCode === 0 && is_array($repoDigests) && $repoDigests === []) {
                $extra[$image] = [
                    'local' => null, 'remote' => null, 'status' => 'local',
                    'checkedAt' => time(), 'reason' => 'local', 'detail' => null,
                ];
                $localOnly++;
                $unverified[] = ['image' => $image, 'reason' => 'local', 'detail' => null];
                $completed++;
                writeImageScanStatus($statusFile, [
                    'running' => true, 'startedAt' => $startedAt, 'finishedAt' => null,
                    'lastCheckedAt' => null, 'completed' => $completed, 'total' => $total,
                    'failed' => $failed, 'localOnly' => $localOnly,
                    'unverified' => $unverified, 'lastError' => null,
                ]);
                continue;
            }

            $out = [];
            $exitCode = 0;
            $errorFile = $extraStatusFile . '.stderr-' . getmypid();
            @exec(
                'PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin'
                . ' timeout 20 /usr/bin/docker buildx imagetools inspect --raw '
                . escapeshellarg($image) . ' 2> ' . escapeshellarg($errorFile),
                $out,
                $exitCode
            );
            $error = trim((string) @file_get_contents($errorFile));
            @unlink($errorFile);
            $raw = implode("\n", $out);
            $manifest = json_decode($raw, true);
            $succeeded = $exitCode === 0 && is_array($manifest) && $raw !== '';
            $failure = $succeeded ? null : classifyImageUpdateFailure(
                $exitCode, $error, $exitCode === 0 && (!is_array($manifest) || $raw === '')
            );
            $remote = $succeeded ? 'sha256:' . hash('sha256', $raw) : $oldRemote;
            $extra[$image] = [
                'local' => null,
                'remote' => $remote,
                'status' => !$succeeded && $oldRemote !== null ? 'stale' : 'undef',
                'checkedAt' => time(),
            ];
            if (!$succeeded) {
                $extra[$image]['reason'] = $failure['reason'];
                $extra[$image]['detail'] = $failure['detail'];
                $unverified[] = ['image' => $image] + $failure;
                $failed++;
            }
            $completed++;
            writeImageScanStatus($statusFile, [
                'running' => true, 'startedAt' => $startedAt, 'finishedAt' => null,
                'lastCheckedAt' => null, 'completed' => $completed, 'total' => $total,
                'failed' => $failed, 'localOnly' => $localOnly,
                'unverified' => $unverified, 'lastError' => null,
            ]);
        }
        ksort($extra);
        $tmp = $extraStatusFile . '.tmp-' . getmypid();
        if (@file_put_contents($tmp, json_encode($extra, JSON_PRETTY_PRINT)) !== false) {
            @rename($tmp, $extraStatusFile);
        } else {
            @unlink($tmp);
        }
        $finishedAt = time();
        writeImageScanStatus($statusFile, [
            'running' => false, 'startedAt' => $startedAt, 'finishedAt' => $finishedAt,
            'lastCheckedAt' => $finishedAt, 'completed' => $completed, 'total' => $total,
            'failed' => $failed, 'localOnly' => $localOnly,
            'unverified' => $unverified, 'lastError' => null,
        ]);
    } finally {
        @flock($lock, LOCK_UN);
        @fclose($lock);
    }
}

if ($argv[1] === '--scan') {
    $afterIndex = array_search('--after', $argv, true);
    $force = in_array('--force', $argv, true);
    $refreshIfCheckedBefore = $force ? PHP_INT_MAX
        : (is_int($afterIndex) && isset($argv[$afterIndex + 1])
            ? max(0, (int) $argv[$afterIndex + 1])
            : 0);
    scanImageUpdates($extraStatusFile, $scanLockFile, $refreshIfCheckedBefore, $scanStatusFile);
    exit(0);
}

$images = [];
if ($argv[1] === '--compose') {
    // 外部 Compose 不能只 cd 到目录:项目名、工作目录和多份 -f 必须与更新任务一致。
    $project = (string) ($argv[2] ?? '');
    $workingDir = (string) ($argv[3] ?? '');
    $files = array_slice($argv, 4);
    if (!preg_match('/^[a-z0-9][a-z0-9_-]{0,127}$/D', $project)
        || !str_starts_with($workingDir, '/') || $files === [] || count($files) > 32) {
        exit(0);
    }
    $command = '/usr/bin/docker compose --project-name ' . escapeshellarg($project)
        . ' --project-directory ' . escapeshellarg($workingDir);
    foreach ($files as $file) {
        if (!is_string($file) || !str_starts_with($file, '/')) exit(0);
        $command .= ' -f ' . escapeshellarg($file);
    }
    exec($command . ' config --images 2>/dev/null', $images);
    $images = array_values(array_filter(array_map('trim', $images)));
} elseif ($argv[1] === '--image') {
    // 【续 147】单镜像模式:ref 为空静默退出
    $one = trim((string) ($argv[2] ?? ''));
    if ($one !== '') {
        $images = [$one];
    }
} else {
    $dir = (string) $argv[1];
    if (!is_dir($dir)) {
        exit(0);
    }
    // 栈内镜像列表(compose v2;失败 → 空数组静默退出)
    exec(
        sprintf('cd %s && /usr/bin/docker compose config --images 2>/dev/null', escapeshellarg($dir)),
        $images
    );
    $images = array_values(array_filter(array_map('trim', $images)));
}
if (!$images) {
    exit(0);
}

$data = json_decode((string) @file_get_contents($statusFile), true);
$data = is_array($data) ? $data : [];

$changed = false;
$currentDigests = [];
foreach ($images as $img) {
    // 缓存文件 key 格式是 repo:tag(无 tag 补 :latest)
    $key = str_contains($img, ':') ? $img : $img . ':latest';
    // 【续 112.1 2026-08-22】key 还要做 PHP ensureImageTag 同款归一化:无 '/' 的
    // Docker Hub 官方镜像补 library/ 前缀 —— 缓存由 reloadUpdateStatus 以
    // library/postgres:18 形式写入,之前拿 postgres:18 直接匹配永远落空,
    // pull 后陈旧 local!=remote 条目残留 → 徽章不消
    if (!str_contains($key, '/')) {
        $key = 'library/' . $key;
    }
    // 当前本地 RepoDigest 集合(形如 repo@sha256:...;本地构建/无 digest 的镜像跳过)
    // 【续 150】取全部而非 [0]:同一 image ID 的 RepoDigests 顺序不保证 tag 当前解析值排第一,
    // 取 [0] 会把旧 index 当成"当前本地 digest"写回缓存,污染 local/remote 比较口径。
    $out = [];
    exec(
        '/usr/bin/docker image inspect ' . escapeshellarg($img)
        . " --format '{{json .RepoDigests}}' 2>/dev/null",
        $out
    );
    $raw = trim((string) ($out[0] ?? ''));
    if ($raw === '') {
        continue;
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        $at = strpos($raw, '@');
        $decoded = $at === false ? [] : [$raw];
    }
    $digests = [];
    foreach ($decoded as $entry) {
        if (!is_string($entry)) {
            continue;
        }
        $at = strpos($entry, '@');
        if ($at === false) {
            continue;
        }
        $digest = substr($entry, $at + 1); // 'sha256:...'
        if ($digest !== '') {
            $digests[$digest] = true;
        }
    }
    if ($digests === []) {
        continue;
    }
    $digest = (string) array_key_first($digests);
    $currentDigests[$key] = $digest;
    if (isset($data[$key]) && is_array($data[$key])) {
        $knownRemote = is_string($data[$key]['remote'] ?? null) ? $data[$key]['remote'] : '';
        // 远端 digest 已在本机集合内 → 本地已是该内容(这就是 pull 成功后的目标值),
        // 回写 local=remote=该值,徽章清除;不在集合内说明缓存里的 remote 陈旧,保持不动。
        if ($knownRemote !== '' && isset($digests[$knownRemote])) {
            if (($data[$key]['local'] ?? null) !== $knownRemote
                || ($data[$key]['remote'] ?? null) !== $knownRemote) {
                $data[$key]['local'] = $knownRemote;
                $data[$key]['remote'] = $knownRemote;
                $changed = true;
            }
        } elseif ($knownRemote === '') {
            $data[$key]['local'] = $digest;
            $data[$key]['remote'] = $digest;
            $changed = true;
        }
    }
}

if ($changed) {
    // 原子写:临时文件 + rename,避免和 unraid-api cron 写冲突时留下半截 JSON
    $tmp = $statusFile . '.tmp-' . getmypid();
    file_put_contents($tmp, json_encode($data, JSON_PRETTY_PRINT));
    @rename($tmp, $statusFile);
}
syncExtraImageUpdates($extraStatusFile, $scanLockFile, $currentDigests);
exit(0);
