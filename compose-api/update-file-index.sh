#!/bin/sh
# 【续 123】全盘文件名索引构建(宿主 cron 低峰跑,或 api.php PUT reindex 显式触发)
# find /mnt/user 会唤醒休眠盘 —— 所以只在计划时段/用户显式触发时跑;
# 产物落 /mnt/cache(SSD 常转),搜索时只读索引文件,阵列休眠盘零接触。
# 用法: update-file-index.sh
# 安装: install-compose-api.sh 拷到插件目录并注册 cron
set -u

INDEX_DIR="${UNRAID_MOBILE_INDEX_DIR:-/mnt/cache/appdata/unraid-mobile}"
INDEX_FILE="${INDEX_DIR}/file-index.tsv"
TMP_FILE="${INDEX_FILE}.tmp.$$"
STATUS_FILE="${INDEX_DIR}/.index-scan-rc.$$"
META_TMP="${INDEX_FILE}.meta.tmp.$$"
LOCK_FILE="${INDEX_DIR}/.index-building"
CANDIDATE="${INDEX_DIR}/.index-building.candidate.$$"

mkdir -p "$INDEX_DIR" || exit 1

# 手动请求通过标准输出等待一次锁确认，后台扫描不能继续占着 PHP 的管道。
handshake=0
if [ "${2:-}" = "--ack" ]; then handshake=1; fi
busy() {
    if [ "$handshake" = 1 ]; then echo busy; fi
    exit 0
}
# 锁住本实例的索引目录，避免两个进程同时清理同一个过期 PID 锁。
exec 9<"$INDEX_DIR" || exit 1
lock_index() {
    if command -v flock >/dev/null 2>&1; then
        # 状态查询清理旧 PID 时会短暂持有共享锁，给它留出释放时间。
        flock -w 0.25 -E 2 9
    else
        php -r '
            for ($i = 0; $i <= 10; $i++) {
                if (flock(STDIN, LOCK_EX | LOCK_NB, $blocked)) exit(0);
                if (!$blocked) exit(1);
                if ($i < 10) usleep(25000);
            }
            exit(2);
        ' <&9
    fi
}
lock_index || {
    if [ "$?" -eq 2 ]; then busy; fi
    exit 1
}

# 结果在释放构建锁之前发布，手动任务由 API 分配 ID，定时任务使用时间戳和 PID。
job_id=${1:-}
case "$job_id" in
    ''|*[!a-f0-9]*) job_id="$(date +%s)-$$" ;;
esac
result_tmp="$INDEX_FILE.result.tmp.$$"
completed=false
previous_dir=
cleanup() {
    # 只移除空目录，回滚本身失败时保留唯一的旧索引。
    if [ -n "$previous_dir" ]; then rmdir "$previous_dir" 2>/dev/null || :; fi
    # 只删自己 PID 持有的锁，避免 stale 锁被接管后误删后继构建的锁。
    if [ -f "$LOCK_FILE" ] && [ "$(cat "$LOCK_FILE" 2>/dev/null || echo '')" = "$$" ]; then
        if printf '{"id":"%s","success":%s}\n' "$job_id" "$completed" > "$result_tmp"; then
            mv -f "$result_tmp" "$INDEX_FILE.result" || echo 'index result write failed' >&2
        fi
        rm -f "$LOCK_FILE"
    fi
    rm -f "$result_tmp" "$CANDIDATE" "$TMP_FILE" "$STATUS_FILE" "$META_TMP"
}
trap cleanup EXIT
trap 'exit 1' INT TERM

# 硬链接原子建锁：candidate 先写完整 PID 再 ln 到锁路径，避免并发检查-写入竞争和空锁窗口。
echo $$ > "$CANDIDATE" || exit 1
attempt=0
while ! ln "$CANDIDATE" "$LOCK_FILE" 2>/dev/null; do
    # 锁文件不存在却 ln 失败 = 权限/只读文件系统等真实错误，绝不能当成 busy 静默 exit 0。
    if [ ! -f "$LOCK_FILE" ]; then
        echo "index lock create failed (filesystem error)" >&2
        exit 1
    fi
    old_pid=$(cat "$LOCK_FILE" 2>/dev/null || echo '')
    if [ -n "$old_pid" ] && [ -d "/proc/$old_pid" ] \
        && tr '\0' ' ' < "/proc/$old_pid/cmdline" 2>/dev/null | grep -q 'update-file-index.sh'; then
        echo "index build already running (pid $old_pid), skip" >&2
        busy
    fi
    attempt=$((attempt + 1))
    if [ "$attempt" -gt 4 ]; then
        echo "index build lock acquisition failed after cleanup attempts" >&2
        exit 1
    fi
    if [ -z "$old_pid" ]; then
        # 旧版本非原子 echo > lock 异常中断遗留的空锁：等 1 秒确认仍为空后清除自愈。
        sleep 1
        if [ -f "$LOCK_FILE" ] && [ -z "$(cat "$LOCK_FILE" 2>/dev/null || echo '')" ]; then
            rm -f "$LOCK_FILE"
        fi
    elif [ "$(cat "$LOCK_FILE" 2>/dev/null || echo '')" = "$old_pid" ]; then
        # 确认锁内容未被其他进程更新后再清 stale 锁。
        rm -f "$LOCK_FILE" "${INDEX_FILE}.tmp.${old_pid}"
    fi
done
rm -f "$CANDIDATE"
if [ "$handshake" = 1 ]; then
    echo "started $job_id" || exit 1
    exec >/dev/null
fi

# find 退出码必须脱离管道单独收集：POSIX `find | sed` 只返回 sed 的退出码，
# find 超时被杀或中途 IO 失败但已输出部分内容时，残缺结果会冒充成功覆盖完整旧索引。
# 用子 shell 跑 find 并把真实 rc 写状态文件（stdout 仍走 sed 流式处理，不落两份全量文件）；
# 外层 sh 会等管道两侧子 shell 与 sed 都结束后再读状态文件。
(
    rc=0
    timeout 600 find /mnt/user -mindepth 1 -path /mnt/user/.trash -prune -o -printf '%p\t%y\n' 2>/dev/null || rc=$?
    for e in /mnt/user/* /mnt/user/.[!.]*; do
        [ "$e" = /mnt/user/.trash ] && continue
        [ -L "$e" ] || continue
        timeout 600 find -H "$e" -printf '%p\t%y\n' 2>/dev/null || rc=$?
    done
    echo "$rc" > "$STATUS_FILE" || exit 1
) | sed 's|^/mnt/user/||' > "$TMP_FILE"
filter_rc=$?
if [ "$filter_rc" -ne 0 ]; then
    echo "index output failed (rc=$filter_rc), keep old index" >&2
    exit 1
fi
find_rc=$(cat "$STATUS_FILE" 2>/dev/null || echo 1)
case "$find_rc" in
    ''|*[!0-9]*) find_rc=1 ;;
esac

if [ "$find_rc" -ne 0 ]; then
    echo "index scan failed or timed out (rc=$find_rc), keep old index" >&2
    exit 1
fi

# 全空(超时/异常)不覆盖旧索引,保留上次的可用副本
if [ ! -s "$TMP_FILE" ]; then
    echo "index build produced empty output, keep old index" >&2
    exit 1
fi

# 【续 124】sidecar meta:条数/构建时间/字节数,indexstatus 读它而不扫大主文件。
# 保留旧索引硬链接用于第二次改名失败时的回滚。目标必须是普通文件或尚不存在。
[ ! -d "$INDEX_FILE" ] && [ ! -d "$INDEX_FILE.meta" ] || exit 1
entries=$(wc -l < "$TMP_FILE" | tr -d ' ')
size=$(wc -c < "$TMP_FILE" | tr -d ' ')
if ! (printf '{"entries":%s,"builtAt":%s,"sizeBytes":%s}\n' "$entries" "$(date +%s)" "$size" > "$META_TMP" \
      && chmod a+r "$META_TMP"); then
    echo "index meta write failed" >&2
    exit 1
fi
chmod a+r "$TMP_FILE" || exit 1
# 强制中断可能留下回滚文件。使用独立目录，不覆盖旧副本，也不依赖 PID 唯一。
previous_dir=$(mktemp -d "$INDEX_FILE.previous.XXXXXXXX") || exit 1
previous="$previous_dir/index"
if [ -f "$INDEX_FILE" ]; then
    ln "$INDEX_FILE" "$previous" || exit 1
fi
# 两次替换之间推迟可捕捉的中断，避免中途执行 EXIT 清理。
trap '' INT TERM
if ! mv -f "$TMP_FILE" "$INDEX_FILE"; then
    rm -f "$previous"
    exit 1
fi
if ! mv -f "$META_TMP" "$INDEX_FILE.meta"; then
    if [ -f "$previous" ]; then
        mv -f "$previous" "$INDEX_FILE" || echo "index rollback failed: $previous" >&2
    else
        rm -f "$INDEX_FILE"
    fi
    exit 1
fi
completed=true
rm -f "$previous"
echo "index updated: $entries entries"
