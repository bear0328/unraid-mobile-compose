#!/bin/sh
# 【续 125】全盘索引 cron 注册/摘除(单一逻辑出处)
# 调用方:Unraid 插件安装/更新(每次开机执行)及 api.php PUT indexcfg(开关/改整点后刷新)
# 逻辑:单次读取并单次写回 crontab(避免两次写之间丢行/重复追加);index-enabled flag 存在则按 index-hour(0-23,缺省 3)整点重注册。
# crontab -l 真实失败(非 no crontab)立即报错退出且不调用 crontab -，绝不把空列表写回清空用户 cron。
set -u
CRONTAB="${CRONTAB:-crontab}"
PLUGIN_DIR="${UNRAID_MOBILE_CONFIG_DIR:-/boot/config/plugins/unraid-mobile}"
RUNTIME_DIR="${UNRAID_MOBILE_RUNTIME_DIR:-/usr/local/emhttp/plugins/unraid-mobile}"
FLAG="${PLUGIN_DIR}/index-enabled"
HOUR_FILE="${PLUGIN_DIR}/index-hour"
BUILDER="${RUNTIME_DIR}/update-file-index.sh"

ERR_FILE="$(mktemp "${TMPDIR:-/tmp}/um-cron-err.XXXXXX")" || exit 1
trap 'rm -f "$ERR_FILE"' EXIT INT TERM

current=""
if ! current=$("$CRONTAB" -l 2>"$ERR_FILE"); then
    if ! grep -qi 'no crontab' "$ERR_FILE" 2>/dev/null; then
        echo "crontab -l failed; abort to protect existing crontab" >&2
        exit 1
    fi
    current=""
fi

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
    {
        if [ -n "$current" ]; then
            printf '%s\n' "$current" | grep -v -e "$BUILDER" -e '# unraid-mobile 文件索引' || true
        fi
        echo "0 $hour * * * $BUILDER # unraid-mobile 文件索引"
    } | "$CRONTAB" - 2>/dev/null
else
    if [ -n "$current" ]; then
        printf '%s\n' "$current" | grep -v -e "$BUILDER" -e '# unraid-mobile 文件索引' | "$CRONTAB" - 2>/dev/null
    else
        printf '' | "$CRONTAB" - 2>/dev/null
    fi
fi
