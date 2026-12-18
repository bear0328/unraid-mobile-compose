# Unraid Mobile

**[English](README.md)** | 简体中文

[![Telegram 交流群](https://img.shields.io/badge/Telegram-交流群-2CA5E0?logo=telegram&logoColor=white)](https://t.me/+l1iA02ZkOK1lNmEx)
[![TestFlight 公开测试](https://img.shields.io/badge/TestFlight-公开测试-0D96F6?logo=apple&logoColor=white)](https://testflight.apple.com/join/c9apZvbG)
[![Docker 镜像版本](https://img.shields.io/docker/v/bear0328/unraid-mobile?sort=semver&label=docker)](https://hub.docker.com/r/bear0328/unraid-mobile)
[![Docker Pulls](https://img.shields.io/docker/pulls/bear0328/unraid-mobile)](https://hub.docker.com/r/bear0328/unraid-mobile)

Unraid Mobile 是一款面向 Unraid 服务器的移动端管理工具，提供原生 iPhone / iPad App，以及可通过 Docker 部署的 Web 版。你可以用它查看服务器状态、管理容器与虚拟机、浏览文件、接收告警，并使用 Emby / Jellyfin 媒体播放等功能。

## 界面截图

| 总览 | 容器 |
|---|---|
| ![总览](docs/screenshots-cn/01-dashboard.png) | ![容器](docs/screenshots-cn/02-containers.png) |

| Compose 栈 | 虚拟机 |
|---|---|
| ![Compose 栈](docs/screenshots-cn/03-compose.png) | ![虚拟机](docs/screenshots-cn/04-vms.png) |

## 主要功能

| 免费版 | Pro |
|---|---|
| 总览仪表盘：CPU、内存、网络、磁盘、阵列、Parity 校验进度与历史趋势 | 容器与虚拟机启停、重启、暂停、恢复及批量操作 |
| 容器与虚拟机列表、容器详情和日志、虚拟机基础详情 | Compose 栈管理、插件管理、容器一键更新 |
| 存储容量、Shares 文件浏览与下载、图片预览、磁盘和缓存池只读浏览 | 虚拟机增强详情、CPU 温度、UPS 监控、磁盘清理 |
| 宿主系统日志、全局搜索、命令面板、配置备份、深色主题 | Shares 上传、新建、删除、重命名与文本编辑 |
| 原生中英文界面、单服务器管理、Web / PWA | Webhook 告警通知及其他持续更新的高级功能 |

部分 Pro 功能需要安装 **Unraid Mobile 宿主插件**。免费基础功能可以只运行 Docker 容器，不安装宿主插件。

## 系统要求

- Unraid OS 7.2 或更高版本。
- 磁盘休眠状态和网络速率统计需要 Unraid OS 7.3+ 且 unraid-api 4.20+；较旧版本仅缺少这两项，其余功能不受影响。
- 当前版本管理一台 Unraid 服务器。
- Docker 镜像仅提供 linux/amd64 架构。

## 快速开始：推荐通过插件安装

### 1. 安装 Unraid Mobile 插件

在 Unraid「插件 → 安装插件」中粘贴以下地址：

```text
https://raw.githubusercontent.com/bear0328/unraid-mobile-compose/master/unraid-mobile.plg
```

全新安装会自动准备所需目录、Docker 模板和 `unraid-mobile` 容器。检测到已有容器或用户模板时，会保留现有部署，不会自动接管或重建。

如果 Docker 尚未就绪或镜像拉取失败，插件仍可完成安装；稍后可在「设置 → Unraid Mobile」查看状态并重试。

### 2. 准备 API Key

1. 打开 Unraid「设置 → API Keys」，为 Unraid Mobile 创建 API Key。
2. 使用 Pro 宿主功能时，打开「设置 → Unraid Mobile」，填写本机 GraphQL 地址和 API Key，然后点击「验证并保存」。
3. 本机 GraphQL 地址默认为 `http://127.0.0.1/graphql`。如果 WebGUI 使用自定义端口，需要带上端口，例如 `http://127.0.0.1:8001/graphql`。

插件只保存 API Key 的 SHA-256 哈希，不保存明文 Key。

### 3. 打开 App 或 Web 版

- **iPhone / iPad：**通过 [TestFlight 公开测试](https://testflight.apple.com/join/c9apZvbG)安装 App。
- **Web 版：**打开 `http://<unraid-IP>:3999`。

在「设置」中填写 Unraid 服务器地址和 API Key。服务器地址不带末尾斜杠，例如：

```text
http://192.168.1.100
```

使用文件管理或宿主系统日志时，再在设置中填写对应的 WebDAV / 日志密码；不使用这些功能则无需配置。

## Pro 激活

Pro 为买断制，一次付费可永久使用已购功能，并包含 1 年更新。购买渠道见 GitHub Releases 或后续公告。

1. 打开「设置 → License」。
2. 输入购买的 Key 并完成激活。
3. 一枚 Key 绑定一台 Unraid 服务器，最多可在 3 台手机或浏览器上激活；在旧设备解除绑定即可释放名额。

首次激活需要联网。激活过程只提交 Key 和服务器标识的 SHA-256 哈希，不提交完整 Key、原始服务器标识或邮箱。已激活设备在本地凭证匹配时可离线恢复 Pro；临时断网或激活服务不可用不会直接撤销已激活状态。

旧格式 Key 已停用，如仍持有旧 Key，请联系项目方重新签发。

## 手动安装：适合自行维护 Docker 的用户

不想安装宿主插件，或只希望使用免费基础功能时，可以手动部署 Compose。完整配置以 [`docker-compose.yml`](docker-compose.yml) 和 [`.env.example`](.env.example) 为准。

```bash
mkdir -p /mnt/user/appdata/unraid-mobile/compose/secrets
cd /mnt/user/appdata/unraid-mobile/compose
curl -fsSL -O https://raw.githubusercontent.com/bear0328/unraid-mobile-compose/master/docker-compose.yml
curl -fsSL -o .env https://raw.githubusercontent.com/bear0328/unraid-mobile-compose/master/.env.example
```

编辑 `.env`，按注释填写 `UNRAID_UPSTREAM` 和 `UNRAID_SERVER_URL`，然后创建文件管理与日志功能所需的密码文件：

```bash
read -r -s -p 'WebDAV password: ' SECRET; echo; printf '%s' "$SECRET" > secrets/dav_password
read -r -s -p 'Syslog password: ' SECRET; echo; printf '%s' "$SECRET" > secrets/log_password
unset SECRET
chmod 600 .env secrets/*
docker compose up -d
docker compose logs unraid-mobile
```

打开 `http://<unraid-IP>:3999`，在设置中填写服务器地址、API Key，以及刚才设置的对应密码。

也可以通过 [`templates/unraid-mobile.xml`](templates/unraid-mobile.xml) 在 Unraid Docker 页面中手动创建容器。

### 常用挂载说明

基础仪表盘、容器和虚拟机查看功能不依赖文件挂载。其他功能按需配置：

| 功能 | 挂载或依赖 | 说明 |
|---|---|---|
| 配置持久化 | `.../config:/usr/share/nginx/html/config` | 建议启用 |
| 文件管理 | `/mnt/user`、`/mnt/cache` 及 WebDAV 密码 | 写操作仅对明确配置为 `rw` 的挂载开放 |
| 磁盘和缓存池浏览 | `/mnt:/mnt:ro` | 只读；新增磁盘后可能需要重建容器 |
| 宿主系统日志 | `/var/log:/hostlog:ro` 及日志密码 | 只读 |
| Compose 管理等 Pro 宿主功能 | `/var/run/php-fpm.sock:/hostrun/php-fpm.sock` 及宿主插件 | 按插件页面说明配置 |

Unassigned Devices 可挂载 `/mnt/disks`，远程 SMB/NFS 可挂载 `/mnt/remotes`，默认建议只读。不要挂载宿主机根目录 `/`，也不要默认把整个 `/mnt` 配置为读写。

## 更新与卸载

- **App：**通过 TestFlight 或后续 App Store 渠道更新。
- **宿主插件：**在 Unraid「插件」页面检查并安装更新。
- **Docker / Web：**通过 App 的容器更新功能，或自行拉取镜像并重建容器。
- **卸载插件：**不会删除已有 Compose 项目、容器、镜像或 `/mnt` 下的用户文件；不再需要 Compose Manager Plus 时可单独处理。

## 隐私与安全

- Web 版 API Key 保存在当前浏览器中，原生 App 的凭据保存在设备上，不会作为 Compose Secret 下发。
- 宿主插件仅保存 API Key 的 SHA-256 哈希。
- 新版服务器配置备份使用 PBKDF2 + AES-256-GCM 加密；恢复口令只保存在本机，不进入备份文件。旧 v1 明文备份仍可恢复，并会在下次成功备份时迁移。
- 宿主插件需要执行部分高权限管理操作。请只使用本仓库及 GitHub Releases 发布的官方版本，不要安装来源不明的插件或脚本。

## 源码与许可

Unraid Mobile 是闭源项目。原生 App、Web 前端及完整应用源码不公开；本公开仓库只提供安装和运行所需的插件文件、部署模板、Compose 示例与用户文档，不是完整应用源码仓库。

本仓库中公开文件的授权条款见 [LICENSE](LICENSE)。仓库公开不代表整个 Unraid Mobile 项目转为开源。

## 更新日志与反馈

- 更新历史：[CHANGELOG_CN.md](CHANGELOG_CN.md)
- 发布版本：[GitHub Releases](https://github.com/bear0328/unraid-mobile-compose/releases)
- 问题反馈：[GitHub Issues](https://github.com/bear0328/unraid-mobile-compose/issues)
- 用户交流：[Telegram 交流群](https://t.me/+l1iA02ZkOK1lNmEx)

## 常见问题

**连接服务器失败怎么办？**

检查服务器地址是否正确且不带末尾斜杠、API Key 是否有效，以及 App 或容器能否访问 Unraid WebGUI。使用自定义端口时，地址中必须包含端口。

**为什么容器详情中的端口或网络信息为空？**

通常是容器本身没有对应配置，例如使用 host 网络时没有端口映射。

**换手机或浏览器后需要重新输入 API Key 吗？**

不一定。已启用服务器配置备份时，可在新设备上通过备份恢复 API Key；加密备份还需输入原恢复口令。没有可用备份时才需要重新输入。API Key 不会在没有备份的情况下自动同步。
