# Unraid Mobile

**English** | [简体中文](README_CN.md)

[![Telegram Group](https://img.shields.io/badge/Telegram-Group-2CA5E0?logo=telegram&logoColor=white)](https://t.me/+l1iA02ZkOK1lNmEx)
[![TestFlight Public Beta](https://img.shields.io/badge/TestFlight-Public%20Beta-0D96F6?logo=apple&logoColor=white)](https://testflight.apple.com/join/c9apZvbG)
[![Docker Image Version](https://img.shields.io/docker/v/bear0328/unraid-mobile?sort=semver&label=docker)](https://hub.docker.com/r/bear0328/unraid-mobile)
[![Docker Pulls](https://img.shields.io/docker/pulls/bear0328/unraid-mobile)](https://hub.docker.com/r/bear0328/unraid-mobile)

Unraid Mobile is a mobile-first management tool for Unraid servers, available as a native iPhone / iPad app and as a Docker-based Web app. Use it to monitor your server, manage containers and virtual machines, browse files, receive alerts, and play media through Emby / Jellyfin.

## Screenshots

| Dashboard | Containers |
|---|---|
| ![Dashboard](docs/screenshots/01-dashboard.png) | ![Containers](docs/screenshots/02-containers.png) |

| Compose stacks | Virtual machines |
|---|---|
| ![Compose stacks](docs/screenshots/03-compose.png) | ![Virtual machines](docs/screenshots/04-vms.png) |

## Features

| Free | Pro |
|---|---|
| Dashboard for CPU, memory, network, disks, array, parity-check progress, and historical trends | Container and VM start/stop, restart, pause, resume, and batch actions |
| Container and VM lists, container details and logs, and basic VM details | Compose stack management, plugin management, and one-click container updates |
| Storage usage, Shares browsing and downloads, image previews, and read-only disk/pool browsing | Enhanced VM details, CPU temperature, UPS monitoring, and disk cleanup |
| Host system logs, global search, command palette, configuration backup, and dark theme | Shares upload, mkdir, delete, rename, and text editing |
| Native Chinese/English interface, single-server management, and Web / PWA | Webhook alerts and other continuously improved advanced features |

Some Pro features require the **Unraid Mobile host plugin**. The free core features can run with only the Docker container and no host plugin.

## Requirements

- Unraid OS 7.2 or later.
- Disk sleep status and network-rate statistics require Unraid OS 7.3+ with unraid-api 4.20+. Older versions only lack these two items; other features continue to work.
- The current version manages one Unraid server.
- The Docker image supports linux/amd64 only.

## Quick start: recommended plugin installation

### 1. Install the Unraid Mobile plugin

In Unraid **Plugins → Install Plugin**, paste:

```text
https://raw.githubusercontent.com/bear0328/unraid-mobile-compose/master/unraid-mobile.plg
```

A fresh installation prepares the required directories, Docker template, and `unraid-mobile` container. Existing containers and user templates are preserved and are never automatically adopted or recreated.

If Docker is unavailable or the image pull fails, the plugin installation still completes. Open **Settings → Unraid Mobile** later to inspect the status and retry.

### 2. Prepare an API key

1. In Unraid **Settings → API Keys**, create an API key for Unraid Mobile.
2. To use Pro host features, open **Settings → Unraid Mobile**, enter the local GraphQL URL and API key, then select **Validate and save**.
3. The default local GraphQL URL is `http://127.0.0.1/graphql`. If the WebGUI uses a custom port, include it, for example `http://127.0.0.1:8001/graphql`.

The plugin stores only the API key's SHA-256 hash, never the plaintext key.

### 3. Open the app or Web UI

- **iPhone / iPad:** install the app through the [TestFlight public beta](https://testflight.apple.com/join/c9apZvbG).
- **Web UI:** open `http://<unraid-IP>:3999`.

In **Settings**, enter the Unraid server URL and API key. The server URL has no trailing slash, for example:

```text
http://192.168.1.100
```

When using the file manager or host system logs, also enter the corresponding WebDAV / log passwords in Settings. These passwords are not required otherwise.

## Pro activation

Pro is a one-time purchase that permanently includes the purchased features and one year of updates. See GitHub Releases or future announcements for purchase channels.

1. Open **Settings → License**.
2. Enter your purchased key and complete activation.
3. One key is bound to one Unraid server and can be activated on up to three phones or browsers. Unbind an old device to release a slot.

The first activation requires network access. Activation submits only SHA-256 hashes of the key and server identity, never the full key, raw server identity, or email address. An activated device can restore Pro offline when its local receipt matches; a temporary network or activation-service outage does not directly revoke an existing activation.

Legacy keys have been retired. If you still hold an old key, contact the project for a replacement.

## Manual installation for self-managed Docker setups

If you do not want the host plugin or only need the free core features, you can deploy Compose manually. Use [`docker-compose.yml`](docker-compose.yml) and [`.env.example`](.env.example) as the authoritative configuration.

```bash
mkdir -p /mnt/user/appdata/unraid-mobile/compose/secrets
cd /mnt/user/appdata/unraid-mobile/compose
curl -fsSL -O https://raw.githubusercontent.com/bear0328/unraid-mobile-compose/master/docker-compose.yml
curl -fsSL -o .env https://raw.githubusercontent.com/bear0328/unraid-mobile-compose/master/.env.example
```

Edit `.env` and follow its comments to set `UNRAID_UPSTREAM` and `UNRAID_SERVER_URL`, then create the password files required by the file manager and log viewer:

```bash
read -r -s -p 'WebDAV password: ' SECRET; echo; printf '%s' "$SECRET" > secrets/dav_password
read -r -s -p 'Syslog password: ' SECRET; echo; printf '%s' "$SECRET" > secrets/log_password
unset SECRET
chmod 600 .env secrets/*
docker compose up -d
docker compose logs unraid-mobile
```

Open `http://<unraid-IP>:3999` and enter the server URL, API key, and the corresponding passwords in Settings.

You can also create the container manually in the Unraid Docker UI with [`templates/unraid-mobile.xml`](templates/unraid-mobile.xml).

### Common mounts

The basic dashboard and read-only container/VM views need no file mounts. Configure additional capabilities only as needed:

| Feature | Mount or dependency | Notes |
|---|---|---|
| Configuration persistence | `.../config:/usr/share/nginx/html/config` | Recommended |
| File manager | `/mnt/user`, `/mnt/cache`, and the WebDAV password | Write actions require a mount explicitly configured as `rw` |
| Disk and pool browsing | `/mnt:/mnt:ro` | Read-only; recreating the container may be required after adding disks |
| Host system logs | `/var/log:/hostlog:ro` and the log password | Read-only |
| Pro host features such as Compose management | `/var/run/php-fpm.sock:/hostrun/php-fpm.sock` and the host plugin | Follow the plugin settings guidance |

Unassigned Devices can use `/mnt/disks`, and remote SMB/NFS mounts can use `/mnt/remotes`; read-only is recommended by default. Do not mount the host root `/`, and do not make all of `/mnt` writable by default.

## Updates and removal

- **App:** update through TestFlight or a future App Store channel.
- **Host plugin:** check for and install updates from the Unraid **Plugins** page.
- **Docker / Web:** use the app's container-update action, or pull the image and recreate the container yourself.
- **Plugin removal:** existing Compose projects, containers, images, and user files under `/mnt` are not deleted. Handle Compose Manager Plus separately if you no longer need it.

## Privacy and security

- The Web API key is stored in the current browser, and native app credentials are stored on the device. They are not distributed as Compose secrets.
- The host plugin stores only the API key's SHA-256 hash.
- New server configuration backups use PBKDF2 + AES-256-GCM encryption. The recovery passphrase stays only on the device and is never included in the backup. Legacy v1 plaintext backups remain restorable and migrate after the next successful backup.
- The host plugin performs some privileged management operations. Install only official versions from this repository and GitHub Releases; do not install untrusted plugins or scripts.

## Source code and licensing

Unraid Mobile is a closed-source project. The native app, Web frontend, and complete application source code are not public. This public repository contains only the plugin files, deployment templates, Compose examples, and user documentation required for installation and operation; it is not a complete application source repository.

The licensing terms for the public files in this repository are in [LICENSE](LICENSE). Publishing this repository does not make the complete Unraid Mobile project open source.

## Changelog and support

- Release history: [CHANGELOG.md](CHANGELOG.md)
- Releases: [GitHub Releases](https://github.com/bear0328/unraid-mobile-compose/releases)
- Feedback: [GitHub Issues](https://github.com/bear0328/unraid-mobile-compose/issues)
- Community: [Telegram group](https://t.me/+l1iA02ZkOK1lNmEx)

## FAQ

**Why can't I connect to the server?**

Check that the server URL is correct and has no trailing slash, that the API key is valid, and that the app or container can reach the Unraid WebGUI. Include the port when using a custom WebGUI port.

**Why are ports or network details empty for a container?**

The container usually has no corresponding configuration. For example, a container using host networking has no port mappings.

**Do I need to enter the API key again on another phone or browser?**

Not necessarily. If server configuration backup is enabled, restore it on the new device to recover the API key. An encrypted backup also requires its original recovery passphrase. Without a backup, re-enter the key. The API key does not sync automatically without a backup.
