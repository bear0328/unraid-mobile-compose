#!/bin/sh
# 【续 125】全盘索引 cron 注册/摘除(单一逻辑出处)
# 调用方:Unraid 插件安装/更新(每次开机执行)及 api.php PUT indexcfg(开关/改整点后刷新)
# 锁内生成并复核快照，再单次写回 crontab。index-enabled flag 存在则按 index-hour(0-23,缺省 3)整点重注册。
# crontab -l 真实失败(非 no crontab)立即报错退出且不调用 crontab -，绝不把空列表写回清空用户 cron。
set -u
CRONTAB="${CRONTAB:-crontab}"
PLUGIN_DIR="${UNRAID_MOBILE_CONFIG_DIR:-/boot/config/plugins/unraid-mobile}"
RUNTIME_DIR="${UNRAID_MOBILE_RUNTIME_DIR:-/usr/local/emhttp/plugins/unraid-mobile}"
FLAG="${PLUGIN_DIR}/index-enabled"
HOUR_FILE="${PLUGIN_DIR}/index-hour"
BUILDER="${RUNTIME_DIR}/update-file-index.sh"

# dev 与正式插件共享系统 crontab。只读打开同一可执行文件作为互斥锁，不改动宿主文件。
cron_bin=$(command -v "$CRONTAB") || exit 1
exec 9<"$cron_bin" || exit 1
if command -v flock >/dev/null 2>&1; then
    flock -w 10 9 || exit 1
else
    php -r '
        for ($i = 0; $i < 100; $i++) {
            if (flock(STDIN, LOCK_EX | LOCK_NB, $blocked)) exit(0);
            if (!$blocked) exit(1);
            usleep(100000);
        }
        exit(1);
    ' <&9 || exit 1
fi

ERR_FILE="$(mktemp "${TMPDIR:-/tmp}/um-cron-err.XXXXXX")" || exit 1
trap 'rm -f "$ERR_FILE"' EXIT INT TERM

read_cron() {
    current=$("$CRONTAB" -l 2>"$ERR_FILE") && return 0
    [ "$?" -eq 1 ] && [ -z "$current" ] &&
        awk 'NR == 1 && tolower($0) ~ /^no crontab for [^[:space:]]+$/ { empty=1 }
             END { exit !(NR == 1 && empty) }' "$ERR_FILE"
}
read_cron || exit 1
original=$current
filtered=$(printf '%s\n' "$original" | awk -v builder="$BUILDER" \
    '!index($0,builder) && !index($0,"# unraid-mobile 文件索引")') || exit 1
if [ -f "$FLAG" ] && [ -f "$BUILDER" ]; then
    hour=$(cat "$HOUR_FILE" 2>/dev/null || echo '')
    case "$hour" in
        ''|*[!0-9]*) hour=3 ;;
    esac
    # 十进制去前导零：不能用 printf %d（会把 08/09 当八进制解析失败），超长/越界数字安全回退 3。
    while [ "${hour#0}" != "$hour" ] && [ "${#hour}" -gt 1 ]; do
        hour=${hour#0}
    done
    [ "$hour" -le 23 ] 2>/dev/null || hour=3
    line="0 $hour * * * $BUILDER # unraid-mobile 文件索引"
    filtered=$(if [ -n "$filtered" ]; then printf '%s\n' "$filtered"; fi; printf '%s\n' "$line") || exit 1
fi
[ "$filtered" != "$original" ] || exit 0
# 发现未使用本锁的外部工具修改时，中止本次写入。
read_cron && [ "$original" = "$current" ] || exit 1
if [ -n "$filtered" ]; then printf '%s\n' "$filtered"; fi | "$CRONTAB" -
