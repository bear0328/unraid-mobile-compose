# Changelog

All notable changes to this project are documented here. Format follows [Keep a Changelog](https://keepachangelog.com/).

## [TestFlight 2.0.0 (232)] - 2027-01-02

- See dashboard snapshots and array status at a glance. Container and VM lists keep their last valid data when a response is incomplete. Storage highlights shares at or above 85% usage. Settings hides the server address again after 15 seconds.

## [2027.01.02.1] - 2027-01-02

- The dashboard can request only the primary network interface. PHP-FPM sends the response before refreshing GPU data. Version checks reject invalid Docker versions.

## [1.7.20] - 2027-01-02

- The Web dashboard distinguishes missing disk usage from zero. Container, VM and disk lists keep the previous snapshot on missing responses.

## [TestFlight 2.0.0 (231)] - 2027-01-02

### Changed

- The dashboard prioritizes critical issues and expands to show other notices. View container CPU, memory and health, sort by usage, or hide metrics. Live metrics require GraphQL WebSocket subscriptions on the server and proxy. Storage now shows the highest reported temperature and disk filters using existing snapshots without waking disks.

## [TestFlight 2.0.0 (230)] - 2027-01-01

### Changed

- Refresh live readings every 3 seconds while using the dashboard. After 2 and 5 minutes of inactivity the interval increases to 5 and 10 seconds. Pause when the dashboard is hidden. Combine status checks and reuse recent list data. Manual refresh remains available.

## [2027.01.01.1] - 2027-01-01

### Changed

- Include CPU temperature in dashboard metrics on request for Pro users. Cache readings for 15 seconds to reduce repeated sensor access. Docker v1.7.19 remains compatible.

## [TestFlight 2.0.0 (229)] - 2026-12-31

### Changed

- Refresh the dashboard, containers, storage and settings. Improve disk usage, cache age and read-only indicators. Fix folder changes and container icons. Hide server addresses when leaving Settings, warn before rebuilding the index and avoid reporting incomplete version checks as up to date.

## [2026.12.31.2] - 2026-12-31

### Changed

- Save a daily index schedule without scanning disks immediately. Protect saved settings during concurrent changes and preserve other scheduled jobs. Improve rebuild tracking, GPU sampling and on-demand container icon loading.

## [1.7.19] - 2026-12-31

### Changed

- Improve dashboard trends and disk status. Fix stale file actions across folders, network interface selection and detection of read-only mounts.

## [TestFlight 2.0.0 (228)] - 2026-12-31

### Fixed

- Keep source folders when moves or renames fail and preserve literal percent escapes in parent names. Verify backup passphrases before saving and allow retries. Continue polling after a failed first status request and show the rebuild result reported by plugin v2026.12.31.1.

## [2026.12.31.1] - 2026-12-31

### Fixed

- Preserve scheduled jobs when reading the crontab fails during uninstall or configuration. Keep the previous index on output failure and return a job ID and outcome for manual rebuilds.

## [1.7.18] - 2026-12-31

### Fixed

- Clear selections when switching storage locations and recheck the target after confirmation. Preserve source folders on failed moves, decode paths once and prevent uploads to read-only locations. Fix file transfers over LAN HTTP and update badges for private registries with ports.

## [TestFlight 2.0.0 (227)] - 2026-12-26

### Fixed

- Settings: separate index write and load epochs so concurrent reads never deadlock `busy` or overwrite newer writes; cancelled first loads in Logs/Plugins no longer mark state loaded or write error/refresh timestamps, and the Settings plugin summary refreshes on server switch; backup passphrase minimum length uses UTF-16 code units on encryption to match Web while decryption accepts legacy native byte-counted packages (GCM authenticated), new passphrases are persisted to Keychain before upload, and `URLError.cancelled` maps to `CancellationError`; License unbind verifies Keychain deletion before clearing state and surfaces errors in every state; host update sessions are kept across same-connection config revisions and validate serverID/API key/URL after every async submission step; connection diagnosis guards each step against server/revision/route changes; forced single-route server saves require that route's own passed tests
- Storage: restore session-scoped first load with cancellation-aware retry and no false error banner; align native autoindex parsing with real Nginx column order (date before size, legacy order tolerated) and directory trailing slashes; state batch delete is permanent and irreversible in both languages; strict weak ordering for descending name sort and hardened `StorageRoot.isSupported`
- Containers: align autostart mutation variables with `DockerAutostartEntryInput`; reset `submitting` on accepted/finished updates; `pollingPaused` pauses local HTTP polling in background without aborting Compose pull→rebuild or batch chains, with run tokens and no mutation replay; normalize image refs with `:latest` on the last path segment
- Dashboard: propagate background `emcmd` wake failures with stderr; live snapshot failure visibility, legacy network rate refetch, sampler backoff and cancellation generation guards
- Paired with Docker/Web v1.7.17 and host plugin v2026.12.26.1

## [2026.12.26.1] - 2026-12-26

### Fixed

- `indexcfg` validates `enabled` and `hour` completely before touching files, snapshots existing flag/hour (aborting 500 if an existing file is unreadable) and rolls back flag/hour plus cron registration on any write or `refreshIndexCron` failure; `refreshIndexCron` returns the real command exit status; auto-build on enable also checks `!indexBuildLockValid()`
- `register-index-cron.sh` reads `crontab -l` once into a temp file and writes `crontab -` once; non-zero `crontab -l` without a "no crontab" message aborts without touching the user's crontab; strips leading zeros with a POSIX loop so `08`/`09` no longer fail `printf %d` octal parsing
- `update-file-index.sh` uses atomic `ln` candidate locking (distinguishes filesystem errors from busy locks, self-heals empty stale locks after recheck, bounds cleanup attempts), writes `find`/`timeout` real status to a status file outside the pipeline so nonzero scans never overwrite a valid index or meta, excludes the root entry via `-mindepth 1`, and stages meta in a temp file before final `mv`
- Backend: `runDiskWake` captures background `emcmd` exit code and stderr; autostart GraphQL variables match `DockerAutostartEntryInput(id/autoStart/wait)`; image refs append `:latest` on the last path segment (ports in registry host preserved) and `docker create` replaces the image token only once
- Manifest `dockerVersion` is `1.7.17`; host plugin update applies backend fixes, Docker container update to v1.7.17 applies Web and entrypoint fixes

## [1.7.17] - 2026-12-26

### Fixed

- Backend `compose-api` (bundled in image and plugin): atomic `indexcfg` validation/rollback with cron status propagation, safe `crontab` read/write handling and POSIX hour normalization, failure-safe `update-file-index.sh` with atomic locks and real `find` exit codes, real `runDiskWake` exit/stderr reporting, GraphQL autostart input alignment, and `:latest` normalization for registry hosts with ports
- `scripts/docker-entrypoint.sh` reads the last mountinfo entry for a mount point's effective options and deduplicates custom storage roots by ID
- Web `parseAutoindex` parses real Nginx autoindex column order (date then size, legacy fallback) and derives `name` from the decoded `href` last segment, fixing truncated long filenames in move/copy/rename/download and size sorting/disk scanning; directory base path trailing slash normalized
- Web Settings `IndexSection` separates status and mutation sequences with a synchronous `busyRef`, requires observing `building` (or a 30s fallback) before clearing manual rebuild state, and re-checks the active server after the rebuild confirmation dialog
- Build/dependency toolchain security updates (Vite, Vitest, Capacitor assets and transitive overrides) bring full `npm audit` to zero

## [TestFlight 2.0.0 (226)] - 2026-12-26

### Changed

- Unify native visual hierarchy across Dashboard, Containers, Storage, and Settings with colored icon badges, icon group headers, and inset rounded list cards (includes build 225's Dashboard summary cards, default-collapsed cards, and fixed-scale trend axis work)
- Containers: merge overview and update-check into one summary card, use selectable summary tiles for filtering, and render container rows as grouped rounded cards with status dots and update indicators
- Storage: replace the toolbar menu with a top segmented Shares/Disks switch, add mutually exclusive summary tiles without summing bytes across shares, group disks by Parity/Data/Cache/Boot, and show the full capacity bar and temperature clearly
- Settings: add a current-server hero card with route caption, masked/visible URL bar, and three quick-action tiles; restyle rows with colored icon badges and status capsules while keeping existing deep links, deletion, and accessibility labels
- Native TestFlight release only; host plugin stays v2026.12.22.2 and Docker/Web stay v1.7.16

## [TestFlight 2.0.0 (224)] - 2026-12-22

### Added

- Show the actual container update stage—pulling, recreating, or finishing—for standalone containers, batch updates, external Compose projects, and compose.manager stacks
- Warn after repeated progress-connection failures and automatically reattach to the original host task without replaying the update request; explain when a pull has had no new log output for 45 seconds
- Add actionable Unraid DNS, Docker proxy, and registry-mirror guidance for TLS, DNS, timeout, reset, EOF, and rate-limit failures during image pulls

## [2026.12.22.2] - 2026-12-22

### Changed

- Increase the shared dashboard GPU-sampling cache from 4 to 10 seconds while CPU, memory, and network metrics retain their existing real-time cadence, reducing `intel_gpu_top`/`nvidia-smi` process launches
- Use non-blocking mutual exclusion for expired GPU samples so other clients reuse cached data; when sampling returns no data and a valid previous sample exists, preserve it and back off for a full TTL instead of clearing the display or launching duplicate samplers
- Host plugin update only; Docker/Web remain v1.7.16 and the native app is unchanged

## [2026.12.22.1] - 2026-12-22

### Changed

- Protect standalone container, external Compose, and compose.manager image pulls with a 30-minute overall timeout; a timed-out or failed pull never proceeds to recreation, leaving the old container unchanged
- Ignore stale update-cache entries for deleted containers and trust matching cached local/remote digests, preventing false update badges while preserving real-update detection and read-only status queries
- Paired with TestFlight 2.0.0 (224); Docker/Web remain v1.7.16

## [TestFlight 2.0.0 (223)] - 2026-12-19

### Fixed

- Align the episode target title with the primary play button's centerline when no resume position exists, rather than centering across the row including the More button; add a coordinate-based UI regression
- Preserve movie and series backdrop aspect ratios and display them fully centered instead of cropping people or artwork in fill mode; poster and episode thumbnail behavior remains unchanged

## [TestFlight 2.0.0 (222)] - 2026-12-19

### Changed

- Center episode resume titles, playback progress, remaining time, and ratings; make the play target more legible, remove its duplicate title when resume progress is present, and keep long overviews left-aligned
- Hide the floating tab bar in movie and series details and restore it on return to Media Center; add UI regressions for duplicate text, tab-bar visibility, and detail navigation

## [TestFlight 2.0.0 (221)] - 2026-12-19

### Added

- Add a season dropdown, five-episode range controls, and horizontally scrollable episode cards to series details, with two columns on iPhone and three on iPad
- Show episode numbers, NFO titles, overviews, real ratings, watched state, and playback progress; tapping a card now starts playback through the existing player instead of opening a separate episode detail page

### Changed

- Unify movie and series details around centered backdrops, titles, overviews, ratings, and cast, with media information moved to the bottom of the page
- Read `CommunityRating` and `CriticRating` in media lists and only show ratings actually returned by the server
- Add in-memory movie and multi-season demos, episode-range unit tests, and UI automation for season/range switching, movie media information, and direct episode playback

## [TestFlight 2.0.0 (219)] - 2026-12-19

### Fixed

- List Emby `Movie` / `Series` metadata items in movie and TV libraries instead of displaying `Folder` directory names; titles now come from each item's NFO metadata
- Restrict season and episode queries to `Season` / `Episode` items so every episode uses its own NFO title with the existing `S01E01 · title` presentation
- Isolate the old folder-list caches from the new metadata-item lists

## [2026.12.18.3] - 2026-12-18

### Changed

- Make container update-status reads strictly read-only: switching tabs, normal refreshes, or stale caches no longer trigger online registry scans; only "Check for updates" starts a full check
- Preserve progress reporting and task reattachment without replaying checks on page entry; Unraid's own update-cache maintenance is unchanged
- Keep container checks/updates, Compose, and official plugin jobs independent of app-specific proxy files, using Unraid OPM and dockerd networking instead

## [TestFlight 2.0.0 (217)] - 2026-12-18

### Fixed

- Component versions page no longer shows a "latest" Docker version lower than the installed container; when the host reports an older latest, display the current version as latest
- Works together with host plugin v2026.12.18.2, which reports Docker latest from the public manifest instead of the installed plugin's APP_VERSION

## [2026.12.18.2] - 2026-12-18

### Fixed

- Docker latest version is read from the public manifest `dockerVersion` entity instead of the installed host plugin's `APP_VERSION`, so Docker-only releases (v1.7.15/v1.7.16) are no longer reported as v1.7.14; legacy manifests without the entity fall back to APP_VERSION
- Release scripts now keep `dockerVersion` in the plugin manifest in sync with the Docker/Web version on both combined and host-plugin-only releases

## [TestFlight 2.0.0 (215)] - 2026-12-18

### Added

- Upgrade native configuration backups to encrypted v2 using PBKDF2-HMAC-SHA256 + AES-256-GCM; keep the recovery passphrase only in the device Keychain and explicitly exclude it from Keychain snapshots
- Add first-time passphrase setup/confirmation, encryption status, and v1/v2 restore to the native backup screen; Chinese/English UI and full dual-simulator XCTest pass, with physical-device testing skipped by convention

### Fixed

- Skip native automatic backups when no recovery passphrase is stored instead of producing another v1 plaintext backup
- Authenticate an existing remote v2 backup before upload; wrong passphrases, tampering, or invalid legacy packages never trigger an overwriting PUT

## [1.7.16] - 2026-12-18

### Added

- Encrypt server configuration backups as v2 with PBKDF2-HMAC-SHA256 + AES-256-GCM; require at least 12 passphrase characters and keep the passphrase only on the local device. Legacy v1 plaintext backups remain restorable and migrate after the next successful backup
- Prefer WebCrypto on HTTPS/localhost and fall back to Noble on LAN HTTP; use CommonCrypto + CryptoKit natively, with fixed vectors proving cross-client compatibility
- Verify v1 restore, v2 migration, wrong-passphrase rejection, and authenticated recovery through real Nginx; the stored payload contains no plaintext and decrypts with AES-GCM authentication

### Changed

- Run automatic backups only when a recovery passphrase is stored locally; exclude that passphrase from safe file exports and server backup contents
- Clarify device-migration FAQ: an available backup restores the API key, an encrypted backup also needs its recovery passphrase, and only a device without a backup must re-enter it

## [1.7.15] - 2026-12-18

### Changed

- Upgrade Web/Docker production dependencies to React Router 7.18.8 and ws 8.23.3, clearing known production dependency advisories; verify deep links and navigation in a real browser
- Add valid-key hash allowlisting, per-IP/per-key/global rate limits, and binding-capacity protection to license activation; same-server rechecks no longer rewrite storage within 24 hours, and allowlist updates for newly issued keys require no restart
- Add storage and allowlist status to license health checks plus scheduled public monitoring; provide AES-256-GCM encrypted backup/restore tooling while clients still upload only SHA-256 hashes and existing binding/offline behavior remains unchanged

### Fixed

- Stop requiring inline release history in the public user README; keep version details in the synchronized CHANGELOG
- Correct the device-migration FAQ: a server configuration backup restores the API key, while a new device without a backup must re-enter it

## [2026.12.18.1] - 2026-12-18

### Changed

- Update the Docker template and public PNG artwork from the latest 1024px native app icon
- Package `unraid-mobile.png` for the Plugins list and host settings page instead of the generic `mobile-screen` symbol; use the same packaged artwork for dev deployments
- Icon-only host plugin release: Docker/Web remain v1.7.14 and the native app is unchanged; no image rebuild or real-host deployment

## [TestFlight 2.0.0 (213)] - 2026-12-16

### Fixed

- Show independent latest versions for the host plugin and Docker image: the plugin consumes `pluginLatest` CalVer while Docker keeps `latest`, with a legacy fallback when the backend lacks the new field
- With independent plugin CalVer, show "All components are up to date" instead of comparing the plugin version to the app's verified Docker version and falsely reporting a newer host version

## [2026.12.16.1] - 2026-12-16

### Fixed

- Switch the host plugin to independent `YYYY.MM.DD.N` CalVer so it upgrades cleanly over legacy date-based and 1.x versions instead of being rejected as older by Unraid
- Read the plugin version from `plugin/VERSION` throughout builds and releases while Docker/Web retain package.json SemVer, preventing either release channel from overwriting the other
- Report the actual package version in `capabilities`; add `pluginLatest` to `latestversion` while retaining `latest` as the Docker version for existing apps, preventing false Docker update notices
- Add a host-plugin-only release path that neither rebuilds/pushes Docker images nor connects to real dev/prod hosts

## [1.7.14] - 2026-12-15

### Fixed

- Add API-key location and full local GraphQL URL/custom-port examples to the host plugin settings
- Persist the validated GraphQL URL alongside the API-key hash and redisplay it when settings reopen; never store or redisplay the plaintext key

## [1.7.9] - 2026-12-15

### Added

- Show current and latest release versions for the host plugin and Docker image in Versions & Updates; the host reads the public plugin manifest read-only, the same source Unraid Plugin Manager checks, with a 10-minute cache
- Update the host plugin in place (Pro) through the official Unraid plugin mechanism without rebuilding the Docker container, preserving the API key and configuration
- Update the Docker image in place (Pro) by pulling the latest image and rebuilding the container; the server task continues during the rebuild, progress resumes when you return, and the new version is verified automatically

### Changed

- The web UI is no longer listed as a separate update component and ships with the Docker image; app updates come from TestFlight / App Store
- Development deployments (dev) are excluded from release update checks and in-place updates
- Legacy host backends keep the pinned-version sync and manual upgrade guide, and fall back to previous behavior when the latest-version endpoint is unavailable

### Notes

- No new Web features; publish coordinated Web/Docker/host plugin v1.7.9 and TestFlight 2.0.0 (209) builds

## [1.7.13] - 2026-12-15

### Fixed

- Fix plugin updates being misreported as "already current" since 1.7.10: the plugin worker compared versions with strcmp, which ranks 1.7.12 below 1.7.9, so the update job reported success without updating. Now uses version_compare

## [TestFlight 2.0.0 (212)] - 2026-12-15

### Fixed

- Force-refresh the container list before a Docker update from the component-versions page, fixing "container replaced externally" when the container was rebuilt outside the app

## [1.7.12] - 2026-12-15

### Added

- Prefer the http_proxy environment variable injected by Unraid Outgoing Proxy Manager via local_prepend.php, so an enabled OPM works with zero configuration and shares the same egress as every system PHP/download channel. Precedence: OPM env > own proxy file > CA proxy.cfg > direct

### Notes

- No new Web features and no native app changes; Web/Docker/host plugin release only

## [1.7.11] - 2026-12-15

### Added

- When no explicit outbound proxy is configured, fall back to the Community Applications `proxy.cfg`, so an enabled CA proxy works with zero additional configuration. Precedence: own proxy file > CA proxy.cfg > direct connection

### Notes

- No new Web features and no native app changes; Web/Docker/host plugin release only

## [1.7.10] - 2026-12-15

### Added

- Optional outbound proxy for our own GitHub channels: write one `http(s)://host:port` line into `/boot/config/plugins/unraid-mobile/proxy` to enable it for latestversion checks, the CA feed and legacy host-update downloads. It does not affect the license center, GraphQL, the docker daemon or the official Unraid plugin manager (which has no proxy support; retry on failure)

### Notes

- No new Web features and no native app changes; Web/Docker/host plugin release only

## [TestFlight 2.0.0 (211)] - 2026-12-15

### Fixed

- Fix the Update Host Plugin button doing nothing: three confirmation alerts on one Form meant only the last-registered alert (Docker) worked reliably, swallowing the plugin and legacy-sync confirmations; they now share a single alert dispatched by type

## [TestFlight 2.0.0 (210)] - 2026-12-15

### Fixed

- The component-versions page now loads on its own: loading previously depended on the settings root task, which could be cancelled when pushing the page and leave it stuck on "Checking…". The page now loads automatically and retries after cancellation, without duplicating completed root loads

## [TestFlight 2.0.0 (209)] - 2026-12-15

### Added

- Update the host plugin and Docker image in place from the component-versions screen, with current and latest release versions

## [1.7.8] - 2026-12-15

### Added

- Expand forced Registry checks with per-image verification details, including local-only images, missing entries, timeouts, rate limits and authorization failures, with safely truncated raw errors
- Expose scan issue metadata through the host update-status response while keeping existing clients compatible

### Changed

- Make native passive pages and logs manual-refresh after their first load: switching tabs or segments and returning to the foreground no longer refetch them
- Keep only Dashboard live metrics on a visible, foreground 2-second loop; CPU temperature and full Dashboard summaries refresh on demand
- Replace continuous VM performance sampling with an explicit two-frame performance snapshot; container and QEMU logs retain incremental cursors but fetch only on demand

### Notes

- No new Web features; publish coordinated Web/Docker/host plugin v1.7.8 and TestFlight 2.0.0 (208) builds

## [TestFlight 2.0.0 (208)] - 2026-12-15

### Added

- Show per-image Registry verification results and failure reasons in the expanded native update-check panel

### Changed

- Remove lifecycle refreshes and the previous 60-second container refresh window; lists, notifications, details and logs reuse loaded data until the user refreshes or completes an operation
- Keep Dashboard live CPU/GPU/memory/network metrics at 2 seconds, move CPU temperature to manual full refresh, and make VM performance an explicit manual snapshot
- Preserve active-job progress polling, job reattachment without replay, incremental log cursors and playback reporting

### Notes

- All 1120 native XCTest cases pass; Chinese/English UI checks pass on iPhone 17 Pro Max and iPad mini

## [1.7.7] - 2026-12-15

### Added

- Add “Check for updates” to the native container overview: explicitly force a background Registry recheck with progress, last-check time and counts for images that could not be verified online
- Add scan metadata, lightweight status and force-check endpoints to the host backend while preserving the existing `updates` array contract; a global lock reuses an active scan

### Fixed

- Clearly warn that update counts may be outdated when the update enhancement fails instead of silently retaining an old snapshot or raw GraphQL flags
- Suspend scan-status polling in the background and reattach with read-only requests in the foreground without replaying the force-check action

### Notes

- No new Web features; publish coordinated Web/Docker/host plugin v1.7.7 and TestFlight 2.0.0 (207) builds

## [TestFlight 2.0.0 (207)] - 2026-12-15

### Added

- Separate ordinary refresh from “Check for updates” on the Containers page, with per-image progress, completion time and partial-verification status for forced scans
- Present update-enhancement errors separately and persist the latest Registry check time with the list snapshot

### Notes

- All 1118 native XCTest cases pass; a real Unraid forced scan and paired Chinese/English UI checks pass

## [1.7.6] - 2026-12-14

### Added

- Add an iOS native app TestFlight public beta entry to the Web UI: a permanently dismissible Dashboard banner and a Settings section linking to the public TestFlight invite, clarifying that new features focus on the native app while the Web UI remains fully usable

### Notes

- Web-only update; the native app does not need an update and no new TestFlight build is uploaded

## [1.7.5] - 2026-12-14

### Fixed

- Prevent Web startup and server-switch rechecks from downgrading an activated user to unverified when the network or activation service is unavailable, or the server `flashGuid` temporarily cannot be read; Pro now remains active during such failures, and only an explicit HTTP 409 cross-server binding response locks it
- Web and the native app now restore directly offline when the local activation receipt matches the current Key and `flashGuid`, without contacting the activation center; first manual activation still requires network access, and changing servers still requires an online recheck

## [1.7.4] - 2026-12-14

### Fixed

- Prevent an Unraid main update-cache rewrite from temporarily overriding fresh post-update entries with an old remote digest, which repeatedly showed “update available” for containers that had already been updated
- Immediately recheck image entries older than a rewritten main cache instead of letting a freshly written supplemental cache file and the normal 24-hour TTL block the scan; other images retain their existing check cadence with no resident polling

### Notes

- This is a Web/Docker/host-plugin backend fix only; the native app does not need an update and no new TestFlight build is uploaded

## [1.7.3] - 2026-12-13

### Changed

- Switch the default first-activation endpoint in Web, the native app and the host PHP backend to the independent `https://license.bearsound.top:16666` service, removing the dependency on Web dev/prod containers; retain `mobile.bearsound.top:16666/license-api` only for legacy-client transition compatibility

### Fixed

- Distinguish connection failures, HTTP 502/503/504, other HTTP errors and invalid responses instead of reporting every activation-service failure as a network problem
- Preserve HTTP 409 cross-server binding rejection and offline Pro recovery with a matching activated cache

## [1.7.2] - 2026-12-13

### Added

- Add a fully isolated local dev plugin and container pipeline with independent settings, configuration, API key, jobs, file index, DockerMan template, port and host API routing; dev payloads are built and deployed locally without GitHub or Docker Hub uploads

### Changed

- Production releases now publish only GitHub, Docker Hub and GitHub Release artifacts instead of updating a live host; users update the prod plugin and container through Unraid
- Standardize user-facing and local prod DockerMan templates on `latest` for stable updates while retaining fixed-version image tags for verification, reproduction and rollback

### Fixed

- Roll back the dev template, image and original running state on every failure exit; independent file-index cron registration and removal no longer delete the other environment's entries

## [1.7.1] - 2026-12-13

### Fixed

- Replace the obsolete Compose release path with preflighted DockerMan template updates through Unraid's official `update_container`, including immutable version tags, HTTP/version/bundle checks, automatic rollback, and preservation of the original running and restart states
- Start newly created plugin containers explicitly and allow safe retries only for plugin-owned incomplete containers whose label, image and template match; external deployments remain untouched

### Notes

- Real Unraid dev update and forced-rollback drills, a full-host reboot, all 1987 Web/host tests, lint and production builds pass; prod and the independent License service remain healthy

## [1.7.0] - 2026-12-13

### Added

- Fresh plugin installations now prepare a Docker template, default directories and mounts, and create the application container; the settings page provides status, start/stop and retry without rolling back the plugin when Docker is unavailable
- Web and native support explicitly mounted Unassigned Devices, SMB/NFS remote locations and `/mnt/custom/<name>` directories, exposing read-only or Pro write actions according to actual `ro/rw` mount permissions

### Changed

- Existing Docker/Compose containers and user templates remain external and are never adopted or overwritten; plugin upgrades and reboots do not pull images or recreate containers, and the Docker template remains the sole source for ports, paths and mounts
- Additional storage uses a separate authenticated DAV endpoint; Docker mount permissions enforce writes, with path-traversal protection, CSP sandbox and nosniff retained

## [1.6.0] - 2026-12-13

### Added

- Deliver the Pro host backend as an independent Unraid plugin with a standard `.plg` manifest, an Unraid settings page, GraphQL-validated API-key setup, SHA-256-only key storage, and immutable GitHub Release payloads with checksum verification
- Add a native component-versions screen showing the real App version/build, host-plugin version, and Docker/Web version; the running image now exposes its own `/version.json`

### Changed

- Run the host API from `/usr/local/emhttp/plugins/unraid-mobile/` instead of injecting PHP into Compose Manager Plus; preserve the external `/compose-api/` route and retain Compose Manager Plus only as the Compose project-data dependency
- Migrate legacy installations by preserving credentials, license receipts, icons, index settings, Compose projects, and every user-owned `/boot/config/go` line while removing only the old unraid-mobile hook and exact legacy PHP paths
- Manage host-plugin updates through Unraid Plugin Manager; new installations add no startup-script hook, and Compose Manager Plus is installed automatically when missing

### Notes

- Verified on a real Unraid 7.4.1 host with PHP 8.4: legacy migration, credential/license preservation, forced plugin reinstall, capabilities, network and dashboard metrics, Pro Compose listing across 19 stacks, and CPU temperature all pass; dev/prod run the candidate image successfully
- Plugin lifecycle tests cover fresh install, dependency installation, mismatched legacy copies, migration, reinstall/restart recovery, and removal. Full Web/host tests, native XCTest, lint, production builds, and local image smoke checks pass

## [TestFlight 2.0.0 (206)] - 2026-12-14

### Fixed

- Restore directly offline when the local activation receipt matches the current Key and `flashGuid`, without contacting the activation center
- Preserve mandatory network access for first activation, online rechecks after changing servers, and cross-server rejection on an explicit HTTP 409 response

### Notes

- Coordinated with Web/Docker/host plugin v1.7.5; all 1115 native XCTest cases pass

## [TestFlight 2.0.0 (205)] - 2026-12-13

### Fixed

- Use the independent License service for native first activation, with distinct Chinese and English messages for connection failures, service unavailability, other HTTP errors and invalid responses
- Preserve cross-server binding rejection and offline recovery with a matching activated cache

### Notes

- Coordinated with Web/Docker/host plugin v1.7.3; all 1115 native XCTest cases pass

## [TestFlight 2.0.0 (203)] - 2026-12-13

### Added

- Add independent App, Unraid Mobile host-plugin, and Docker/Web version rows with real installed versions and component-specific update guidance
- Add complete Chinese and English plugin-management guidance and a shorter English navigation title after same-device visual verification

### Notes

- Coordinated with Web/Docker/host plugin v1.6.0. Chinese and English layouts pass on iPhone 17 Pro Max and iPad mini; full native XCTest passes

## [TestFlight 2.0.0 (202)] - 2026-12-13

### Improved

- Add dedicated top-bar Subtitles and Audio Tracks buttons to the shared native player, keeping the bottom controls on one row in portrait and landscape for file/STRM previews and Emby/Jellyfin playback
- Separate subtitle tracks, external subtitles, timing, and encoding from audio-track selection; selecting a track dismisses its panel, and playback controls remain visible while either panel is open

### Notes

- Chinese and English portrait/landscape layouts are verified on iPhone 17 Pro Max, with subtitle/audio panels also checked on iPad mini; full native XCTest 1106/1106 and the Debug build pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (201)] - 2026-12-12

### Improved

- Remove the redundant Core Metrics heading from Dashboard so the four summary cards move up and use the available space more efficiently

### Notes

- Chinese and English Dashboard layouts are verified on the same iPhone 17 Pro Max in light appearance; full native XCTest 1105/1105 and the Debug build pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (200)] - 2026-12-12

### Added

- Restore Live TV channel categories using Emby Tags first, with an exact read-only M3U `group-title` fallback when Tags are unavailable; add horizontal category filters, per-server/user selection memory, automatic selected-category scrolling, and complete Live TV pagination without changing ordinary library paging
- Preserve category text in offline cache while keeping M3U and playback URLs out of cached channel data; M3U requests never receive the Emby API key, and fallback failures do not block channel browsing or playback

### Fixed

- Constrain landscape channel logos to their grid cards so adjacent content no longer overlaps

### Notes

- Verified all 102 real Emby channels across four recovered categories, including actual playback of one channel from each category; Chinese and English list/grid layouts pass on iPhone 17 Pro Max and iPad mini. Full native XCTest 1105/1105 and the Debug build pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (199)] - 2026-12-12

### Improved

- Align dashboard hero uptime with the server title, consolidate array and connection status into a readable status-dot badge with white text, remove the duplicate online label, and show update times using only hours and minutes
- Add inline previews to Docker and Virtual Machine summary cards: expand up to three items with their states and open the full management list through View All, reusing existing data without additional requests or polling

### Notes

- Add English and Chinese localization for the new controls plus a minute-format regression test. Full native XCTest 1102/1102 and the Debug build pass; Chinese and English layouts are verified on the same iPhone 17 Pro Max in light appearance with no overlap, clipping, or unexpected wrapping
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (198)] - 2026-12-12

### Fixed

- Actually fix Continue Watching and Latest poster cards clipping their first character at the leading edge: the fixed card width now uses leading alignment so long titles, episode subtitles, and progress labels keep their first character intact (197 constrained text width but missed the center-alignment root cause)
- Fix the media home occasionally getting stuck with a persistent spinner and an empty Continue Watching row when a request hangs or a load is cancelled; loading now resets on cancellation/errors and gains a 30-second watchdog

### Notes

- Re-verified Chinese and English layouts against real Emby data in the simulator; full native XCTest green (including 2 loading regressions), Release archive/signature validation pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (197)] - 2026-12-12

### Fixed

- Keep the container page large title synchronized with the top-right selector and visible content across Containers, Compose Stacks, and Virtual Machines
- Constrain Continue Watching poster text to the card width so long titles, episode subtitles, and progress labels no longer clip at the leading edge

### Improved

- Collapse the App Lock explanation behind an accessible About App Lock disclosure while preserving the full help text on demand
- Move array status to the top-right of the server hero name row and allow the Array Storage summary title to scale down slightly so the full English title remains visible

### Notes

- Chinese and English same-scenario layout checks pass for the changed screens. Full native XCTest 1099/1099 and Release archive/signature validation pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (196)] - 2026-12-11

### Improved

- Remove duplicate horizontal insets from the four dashboard summary metric cards so their outer edges align with the server hero and resource detail cards
- Refine the server hero status row: keep array state on the left, group uptime and connection state on the right with fixed spacing, keep uptime and update time on single lines, use monospaced digits for the timestamp, and reduce the connection icon and vertical padding

### Notes

- Chinese and English layouts are compared in the same scenario on iPhone 17 Pro Max with no overlap, clipping, or unexpected wrapping. Full native XCTest 1098/1098 and a Release build pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (195)] - 2026-12-11

### Fixed

- Persist Emby resume positions in the selected user's `UserData` after Progress and Stopped instead of relying only on API-key session reports, which return HTTP 204 without binding the session to a user or saving that user's resume position
- Send `TimeUpdate` / `Pause` progress events and write the final user position after session shutdown so server-side thresholds cannot clear it afterward. Preserve absolute VLC elapsed time, retry/flush ordering, and the existing 95% completion boundary; Live TV does not write resume data and Jellyfin behavior is unchanged

### Notes

- Add regression coverage for per-user writes, completion state, Live TV exclusion, and progress event names. Full native XCTest 1098/1098 and a Release build pass
- Verify the new sequence against real Emby 4.10.2: Started, Progress, UserData, Stopped, and final UserData all succeed, preserving 1899.583 seconds at 66.79% after Stopped. Physical-device cross-client acceptance remains pending
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (194)] - 2026-12-06

### Fixed

- Route only HTTPS Live TV channels through a loopback stream bridge backed by `URLSession`, allowing the system to fall back from unreachable IPv6 to IPv4 instead of leaving VLCKit stuck connecting to an invalid AAAA address. HTTP Live TV remains direct, no DNS change is required, and ordinary movie, episode, STRM, and WebDAV playback remain unchanged
- Preserve the single actual playback connection without a `Range: bytes=0-0` preflight, stream authentication, MPEG-TS options, cross-origin redirect credential stripping, bounded streaming backpressure, and listener/upstream teardown on stop, retry, or player deallocation

### Notes

- Add HTTPS bridge regression coverage alongside the existing HTTP direct-play test. Full native XCTest 1096/1096 and a Release build pass
- Verify sustained public First Financial Channel output, Anhui Satellite TV channel switching, actual IPv4 upstream connections, and Emby LiveStream consumer counts returning to zero in the simulator. Physical-device Wi-Fi long playback, channel switching, and exit/reentry remain pending; Beijing Documentary's independent upstream 503 is outside this fix
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (193)] - 2026-12-06

### Fixed

- Keep Live TV playback on one VLC connection instead of reusing the ordinary media preflight. The previous `Range: bytes=0-0` request disconnected after the first byte, causing Emby to close the newly opened LiveStream before VLC could connect
- Preserve previous-player retirement, stream authentication, MPEG-TS options, and Live TV's no-resume/no-seek behavior. Ordinary movie, episode, remote STRM, and WebDAV resolution remain unchanged

### Notes

- Add a regression test proving Live TV loading performs zero preflight requests and retains playback authorization and decoding options. Full native XCTest 1095/1095 and a Release build pass
- Verify sustained First Financial Channel output against real Emby and continuous MPEG-TS delivery through the public route. Physical-device public playback remains pending; Beijing Documentary's independent upstream 503 is outside the app routing fix
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (192)] - 2026-12-06

### Fixed

- Browse Live TV libraries through the dedicated `/LiveTv/Channels` endpoint instead of ordinary folder items. Accept only real `TvChannel` results, preserve server pagination offsets after defensive filtering, support name sorting and logos, and isolate Live TV caches from legacy directory entries
- Exclude Live TV libraries and channels from the home Latest section and rebuild stale snapshots under a new cache key. Preserve the existing Continue Watching / Libraries / Latest layout without adding a channel rail or EPG
- Fetch channel details when the list omits playback sources, with cancellation and duplicate-tap protection. Live playback no longer restores or saves resume positions, disables seeking and ±15-second jumps, and reports zero position with `CanSeek=false`

### Notes

- Add Chinese and English loading, empty-state, and channel-subtitle strings. Full native XCTest 1094/1094 and a Release build pass
- Real Emby returns 102 channels; Chinese/English iPhone channel lists, the iPad mini channel list, and initial Anhui Satellite TV video output are verified. Sustained playback, channel switching, and physical-device interaction remain pending
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (191)] - 2026-12-06

### Added

- Add complete English localization across native dashboard, containers, Compose, VMs, storage, files, plugins, notifications, media browsing, playback, settings, errors, accessibility labels, and permission descriptions
- Follow the system language by default: Chinese systems use Simplified Chinese and other languages use English. Settings → General → Language also provides System, Simplified Chinese, and English options; changes apply immediately without restarting the app, rebuilding the server store, replaying tasks, or resetting playback

### Improved

- Localize dates, durations, progress, media-track presentation, dynamic errors, and route diagnostics while preserving server content, protocol values, and original technical fields
- Keep task outcomes, error classification, and automatic retries tied to structured values rather than translated display text. Preserve existing Chinese behavior and business logic

### Notes

- Full native XCTest 1087/1087 and a Release build pass. Chinese/English management screens are checked on iPhone 17 Pro Max and iPad mini A17 Pro, with additional English player-control and media-details checks
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (190)] - 2026-12-05

### Fixed

- Fix a false “connection input changed” error when saving a verified Public route. Final save now uses the same `canSave` result as the button instead of dropping the Public address in a second validation

### Notes

- Add Public-address normalization and save-gate regression coverage; all 1069 native XCTest cases pass
- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed

## [TestFlight 2.0.0 (189)] - 2026-12-05

### Added

- Add Local/Public routes for one Unraid server with independent home and public App/API and WebGUI entries, automatic selection, Local-only/Public-only modes, manual switching, current-route visibility, and read-only diagnostics
- Treat existing server URLs as Local automatically, include the new routes in configuration backups, and preserve legacy configurations and backups; no Tailscale-specific integration is included

### Improved

- Use the selected route across GraphQL, Compose, WebDAV, logs, files, License, configuration backup, and host tasks. Persistent clients share the verified address so the next request follows network or manual route changes directly
- Retry only GET/HEAD and ordinary queries across routes after transport failures. Authentication and business errors do not switch routes; mutations, PUT, MOVE, and DELETE update only the next preferred route and are never replayed. No background polling is added

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed
- Full native XCTest 1068/1068 and simulator Settings checks pass. Real home Wi-Fi, cellular, public HTTPS/port-forwarding, and NAT-hairpin switching acceptance remains required

## [TestFlight 2.0.0 (188)] - 2026-12-05

### Fixed

- Hide the dashboard attention section after its warning has been read and no actionable items remain, instead of leaving a persistent "No items need attention" placeholder. Core metrics move up automatically, and the section returns when a new warning, connection issue, array state, or active Parity check requires attention

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed
- Full native XCTest 1059/1059 passes with no failures, skips, or runtime warnings

## [TestFlight 2.0.0 (187)] - 2026-12-05

### Improved

- Rework native refresh scheduling around two-second dashboard live metrics and a Pro-only 30-second CPU-temperature loop, with 5/10/30/60-second failure backoff. System status, uptime, array state, memory/swap details, disk sleep state, and Parity now refresh only through their explicit entry, foreground, manual, or post-action paths
- Remove resident polling for containers, Compose stacks, VMs, notification summaries, and full system logs. Storage opens from local snapshots without requests, shares and pools refresh manually, and container/VM logs add reentry-safe incremental refresh controls
- Stop player UI timers and periodic Emby progress reports while paused or backgrounded. Real playback events can still send a single report, and queued non-forced periodic reports are discarded

### Fixed

- Suspend every page and task-progress polling loop in the background. Returning to the foreground refreshes only the visible page and reattaches host, Docker, Compose, plugin, CA, container-edit, and index tasks by their original job/request IDs without replaying mutations
- Preserve task state across observation pauses, use fast polling for five minutes followed by ten-second slow polling, and show an outcome-pending state instead of reporting a server failure when the observation budget is exhausted
- Prevent cancelled or invisible-page async responses from starting fallback requests, refreshing lists, triggering completion callbacks, or dispatching the next batch operation

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.17, with no server deployment or install-script rerun needed
- Full native XCTest 1059/1059 and a Release build pass. Real-device background switching, background audio, and long-running server-task acceptance remain required on 187

## [TestFlight 2.0.0 (186)] - 2026-12-05

### Added

- Reorganize the native dashboard around a live server-status hero, an attention summary, and fixed CPU, memory, network, and array-storage metric cards with lightweight trends
- Add a persistent dashboard layout editor for ordering and collapsing detailed cards. Summary actions expand and scroll to the matching detail, while the fixed core matrix stays consistent
- Use the v1.5.17 `dashboardmetrics` aggregate endpoint for per-second CPU and network deltas, with automatic legacy GraphQL fallback and stale-response isolation

### Improved

- Report online, cached, degraded, and offline states from actual data freshness instead of always showing Online. Show the last update time and distinguish temporary network failures from unsupported host capabilities
- Keep disks on explicit-only loading without actively waking sleeping disks, retain 60-second container/VM polling, pause dashboard polling while layout editing is covered, and support iPhone two-column, iPad four-column, and accessibility single-column layouts

### Notes

- Best used with Web/Docker/compose-api v1.5.17 and the synchronized host package; older hosts retain the automatic fallback
- Full native XCTest 1051/1051 and a Release build pass. iPhone 17 Pro Max and iPad mini 7 light/dark, accessibility, detail-navigation, and layout-editor checks pass; real-device interaction acceptance remains required on 186

## [1.5.17] - 2026-12-05

### Added

- Add a free read-only `dashboardmetrics` compose-api endpoint that returns CPU cumulative ticks, memory, network cumulative counters, RAPL power, and GPU metrics in one request, allowing the native dashboard to derive per-second CPU usage and real network rates
- Fall back to the legacy GraphQL live-metrics path when an older host explicitly reports an unknown action, without probing again every second or allowing a slower legacy response to overwrite a newer aggregate snapshot

### Notes

- No Web feature changes; Docker and compose-api advance to v1.5.17 and the host package must be synchronized. The aggregate endpoint does not read block devices or wake sleeping disks, and container/VM polling remains at 60 seconds
- All 1,957 Vitest cases, compose-api tests 159/159, PHP syntax, release-file SHA-256 checks, and full native XCTest 1051/1051 pass. Public raw-package hashes match; dev/prod run v1.5.17 with the same bundle, and the real Unraid host master/executed `api.php` hashes match v1.5.17. An isolated live-host request returns valid CPU, memory, network, power, and GPU fields without replacing the production API key

## [TestFlight 2.0.0 (185)] - 2026-12-05

## [TestFlight 2.0.0 (185)] - 2026-12-05

### Added

- Use Emby/Jellyfin Next Up for the series primary action, including cross-season playback independent of the season being browsed. Fall back to the existing episode-selection rules when Next Up is unavailable, empty, or has no playable source
- Add section-specific retry actions on the media home page while retaining the last usable Continue Watching and Latest Content snapshots after partial failures

### Improved

- Prioritize Continue Watching on the media home page, add watched percentage and remaining time to resume cards, and make library shortcuts more compact
- Share the same resume decision between detail-page presentation and actual playback, show the real resume position in the primary button, and reorganize playback technical details into summary, current tracks, collapsed additional tracks, advanced statistics, and metadata
- Confirm real video frames or audible output separately from player readiness, clear buffering only after actual output progresses, detect stalled playback, and provide privacy-safe playback diagnostics without changing Direct Play, STRM session retention, or progress-report barriers
- Improve update-progress readability with two-line item names, dedicated source subtitles, and consistent category/action progress rows

### Fixed

- Keep player top and bottom controls inside narrow screens when long episode summaries and a next-episode action are present, preserving all control hit targets

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.16, with no server deployment or install-script rerun needed
- Full native XCTest 1048/1048 and a Release build pass. iPhone 17 Pro Max and iPad mini 7 presentation checks cover the media home and cross-season detail page; real Emby, MKV STRM, and real-device playback acceptance remain required on 185

## [TestFlight 2.0.0 (184)] - 2026-12-05

### Improved

- Rename the host version reference to App Verified Version. Matching versions now show Compatible, No Sync Needed, while a newer host explicitly shows Host Version Is Newer Than App Verified Version, avoiding the implication that both version numbers must match exactly
- Older hosts still receive the existing sync prompt; only shared version comparison and presentation copy change, with no upgrade-behavior changes

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.16, with no server deployment or install-script rerun needed
- Full native XCTest 1038/1038 with zero failures, skips, or runtime warnings; real-device interaction acceptance remains required on 184

## [1.5.16] - 2026-12-05

### Fixed

- Prevent stale supplemental image-update entries from overriding newer primary cache data and incorrectly removing container update badges. Select the fresher result for each image using its own check time and the primary cache modification time, so SearXNG and other containers no longer show an update briefly and then lose it after refresh or tab switching

### Notes

- No Web feature changes; Docker and compose-api advance to v1.5.16 and the host package must be updated. The native TestFlight build is unchanged
- All 1,955 Vitest cases pass; the real Unraid cache confirms that SearXNG remains correctly identified as updatable

## [TestFlight 2.0.0 (183)] - 2026-12-05

### Improved

- Unify the container and storage segment menus: both pages keep a fixed page title and show the current segment name with a chevron. Switching between Containers, Compose Stacks, and VMs no longer changes the large title, and the current segment stays visible after the title collapses
- Rework plugin management with the same status-card filtering as the containers page: an All/Updatable overview card, updatable plugins grouped first, combined search and filtering, and the update-all button moved into the overview card
- Remove the standalone section titles from the dashboard disk and parity cards, matching the memory and network cards

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1037/1037 and a Release build pass. Container segments, storage, and plugin management are checked on iPhone 17 Pro Max and iPad mini 7; real-device interaction acceptance remains required on 183

## [TestFlight 2.0.0 (182)] - 2026-12-05

### Improved

- Refine native refresh scheduling: load full dashboard data on entry, foreground return, and manual refresh; run the 10-second status loop and 1-second live loop only while the dashboard is visible and the app is active. Poll containers and VMs at 60 seconds within their visible scopes, and poll notifications only in the foreground
- Move plugin update prompts exclusively to Settings → Plugin Management. Show the update count and up to two full plugin names with proper wrapping, and remove the duplicate dashboard card while retaining the global-search navigation entry
- Remove the obsolete polling-interval setting and its configuration-backup field

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1036/1036 and a Release build pass. Long-name presentation is checked on iPhone 17 Pro Max, with an iPad mini 7 settings-layout check; real-device interaction acceptance remains required on 182

## [TestFlight 2.0.0 (181)] - 2026-12-05

### Added

- Add disk search using existing disk snapshots, pools, and `diskN` caches without new requests or disk wakeups. Data disks and pools open their read-only directories; parity and boot disks open the Storage disk section, with a matching feature entry

### Improved

- Simplify global-search filters to **All / Features / Containers / Compose / VMs / Shares / Disks**, clarify the Chinese labels, and remove the dedicated top-level Files tab
- Place all-files / STRM-link / other-file filters directly under All. They filter only the file group without hiding other local results or issuing another request

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1035/1035 with zero runtime warnings and a Release build pass. iPhone 17 Pro Max and iPad mini 7 presentation checks pass; real-device interaction acceptance remains required on 181

## [TestFlight 2.0.0 (180)] - 2026-12-04

### Added

- Add secondary file-type filters to native global search: **All files**, **STRM links**, and **Other files**. STRM extensions are case-insensitive, while directories always belong to Other files even when their names end in `.strm`

### Improved

- Switching file type filters only filters already-returned results and never starts another request. The top-level All category remains unfiltered, reset restores All files, and type-specific empty states explain how to reveal other results

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1032/1032 with zero runtime warnings and a Release build pass. Secondary filter presentation checks pass on iPhone 17 Pro Max and iPad mini 7 simulators; real-device interaction acceptance remains required on 180

## [TestFlight 2.0.0 (179)] - 2026-12-04

### Added

- Rework native global search with the media-search presentation: a rounded search field, eight reusable recent keywords with clear/refill actions, and filters for all results, pages, containers, VMs, shares, Compose, and files
- Show every matching cached item in single-type views while retaining ranked groups and result limits in the all-results view. Share the search field, recent-keyword list, and filter bar with media search

### Improved

- Unify result rows, file-search actions, progress, errors, and empty states. Automatically reveal the selected filter and distinguish an idle file search from a completed search with no matches
- Replace result-based recent entries with deduplicated query terms stored only on the device. Local filtering still reads only existing caches; file search remains explicitly triggered, Pro index search does not wake disks, and free real-time full-disk search retains system confirmation and stale-response isolation

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1030/1030 and a Release build pass. Light/dark presentation checks pass on iPhone 17 Pro Max and iPad mini 7 simulators; real-device interaction acceptance remains required on 179

## [TestFlight 2.0.0 (178)] - 2026-12-04

### Added

- Add a dedicated media-search page to the player home, searching every library accessible to the selected Emby/Jellyfin server user with filters for movies, series, episodes, and music
- Open results through the existing detail, album/artist directory, and audio-queue flows. Support debounced input, incremental paging, deduplication, and recent searches isolated by server and user

### Improved

- Invalidate stale requests after query, filter, server, or user changes to prevent mixed results. Keep recent searches out of configuration backups; media search never reads the Unraid file index or spins up sleeping disks

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1023/1023 passes. A real Emby search returns all 47 results without errors, and light/dark presentation checks pass on iPhone 17 Pro Max and iPad mini 7 simulators; real-device interaction acceptance remains required on 178

## [TestFlight 2.0.0 (177)] - 2026-12-04

### Improved

- Separate cards and inset regions from the page canvas with a cool-gray background, white cards, hairline borders, and subtle shadows in light mode; dark mode uses a blue-black canvas and layered gray-blue surfaces
- Unify light/dark surfaces across the home hero, search entry, network-rate tiles, container/VM filters, dashboard, containers, Compose, storage, settings, global search, and directory browsing. Support Increase Contrast without changing layouts or interactions

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Light/dark presentation checked on iPhone 17 Pro Max and iPad mini 7 simulators. Full native XCTest 1016/1016 and a Release build pass; real-device visual acceptance remains required on 177

## [TestFlight 2.0.0 (176)] - 2026-12-04

### Fixed

- Fix the episode picker incorrectly showing no playable episodes after direct playback from Home > Continue Watching. Support Emby episode responses that provide `SeasonId` without `ParentId`, using the correct season consistently for current-season selection, grouping, picker contents, and next-episode navigation
- Preserve compatibility with legacy `ParentId` responses and disk caches. When season IDs are absent, select the season matching the current episode number instead of defaulting to season one

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Add regression coverage matching the real Emby 4.10.2 response shape. Full native XCTest 1016/1016 and a Release iOS-device-target build pass; real-device picker and automatic-advance acceptance remain required on 176

## [TestFlight 2.0.0 (175)] - 2026-12-04

### Added

- Add whole-series episode selection to the Emby player: season switching, current-episode location, artwork, progress, and watched indicators. Opening an episode directly from home also builds the full-series queue, so cross-season selection no longer requires returning to details
- Add Next Episode and automatic advance. The current season loads first, remaining seasons follow with bounded concurrency, adjacent episodes are ordered explicitly by season/episode number, and missing, virtual, or unplayable entries are excluded. The lock-screen next command uses the same transition
- Automatic advance is enabled by default with a five-second countdown, cancel/play-now actions, and a persistent opt-out in playback settings. Automatic and manual Next Episode start from the beginning; episode-picker selections follow the target episode's resume position

### Fixed

- Episode changes keep the player open, finalize the old episode exactly once, and delay the new Started report until the old Stopped report completes. Selecting another episode or closing during the countdown cancels the old task, preventing cross-item progress and unintended playback

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1015/1015 and a Release iOS-device-target build pass. In-season/cross-season advance, series finale, picker resume, and episode-transition progress still require real-device acceptance on build 175

## [TestFlight 2.0.0 (174)] - 2026-12-04

### Fixed

- Fix Emby progress missing from the server and other clients, regressing after close/reopen, or reporting the pre-seek position on an immediate close. Started/Progress/Stopped now run in order with bounded retries, playback owns finalization, final position uses the player's absolute time, and an unconfirmed seek reports the user's target
- Serialize the previous Stopped report before a new session for the same server, user, and item across details, home, directories, and music. Handle reporters created before the old stop, very fast closes, unknown durations, background playback, and natural completion without an old position overwriting a newer session
- Bind each server UserData snapshot to its request time. Confirmed positions bridge stale snapshots, fresh snapshots restore server authority, and late responses cannot clear newer local progress. Post-playback details bypass URLCache, while home, directories, and nested detail pages refresh together
- Same-source STRM reopen still retains the player and canvas. Emby and WebDAV share the retained-session implementation, while non-retained players finish final destruction in the background

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 1008/1008 and a Release iOS-device-target build pass. Real Emby cross-client resume, pause/seek/close, and rapid reopen still require real-device acceptance on build 174

## [TestFlight 2.0.0 (173)] - 2026-11-29

### Fixed

- Fix 172 still failing on the second real-device Emby STRM session. The complete detail-page flow with the correct MKV confirms that reusing a media-cleared player stalls on the second first frame, while creating a player per session triggers 401/403 from the third session onward
- The Emby detail page now retains the same playback session, player, and canvas. Reopening the same item and source resumes the paused session without another preflight or media connection. Changing item/source, starting from the beginning, a ten-minute pause, errors, no first frame, and completion invalidate it; external subtitles retain the original teardown path
- Navigating into another detail page releases the old session. Resume failures no longer produce a false ready state, and invalidated sessions use fresh playback state instead of repeatedly resuming a broken session

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 999/999 and a Release iOS-device-target build pass. The correct Toy Story 5 MKV completes eight real-device Release cycles through the complete detail-page play, close, and reopen flow. msgo records one 302 for the first session and no later request or 401/403; screenshots confirm actual video frames. **172's automated acceptance selected a same-named ISO, invalidating its earlier pass result. The user's original manual flow and background exit still require final acceptance**

## [TestFlight 2.0.0 (172)] - 2026-11-29

### Fixed

- Fix 171 still returning 401/403 on the third real-device playback. Diagnostics on the correct MKV STRM confirm that the second close stalls in `libvlc_media_player_release`, after which both the next original request and its fresh-link retry return 403
- After stopping and releasing media, retain the player in a one-instance reuse pool instead of repeatedly destroying and creating libvlc. Failed starts also clear old media, while abnormal sessions remain fail-closed
- MPEG-TS and subtitle-encoding rebuilds still force a fresh player; reused players explicitly restore the current session rate so video/music cannot inherit an old rate

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 996/996 with zero runtime warnings and a Release iOS-device-target build pass. The correct Toy Story 5 MKV remote STRM completes twelve real-device Release playback, close, and recreation cycles with HTTP 206 and no 403. **The user's original flow and background exit still require final acceptance**

## [TestFlight 2.0.0 (171)] - 2026-11-29

### Fixed

- Fix 170 still returning 401/403 on the third real-device playback. msgo shows each session played for about eight seconds, while both the third original request and its fresh-link retry failed, ruling out an overly fast reopen or an expired direct URL. The `Stopped` state alone does not prove the old media input has been released
- Synchronously detach and release media in the background after an explicit `Stopped`, and allow the next remote preflight only after old-input cleanup completes. Detachment remains off the main thread, and the connection gate stays closed on abnormal teardown

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 994/994 and a Release iOS-device-target build pass. The actual Toy Story 5 remote STRM completes twelve eight-second cycles of real playback, close, and recreation without a third-or-later 401/403 or a fresh-link retry. **The original Emby flow and background exit still require real-device user acceptance**

## [TestFlight 2.0.0 (170)] - 2026-11-29

### Fixed

- Fix 169 still returning 401/403 on the third real-device playback after two successful sessions. Detaching media immediately after `stop_async` made `NothingSpecial` look like a closed connection, allowing preflight to proceed while old streams remained open and retriggering 115's `pmt 3-2` same-source limit
- Retirement now accepts only an explicit `Stopped` state as input shutdown. Normal close still does not wait for full deallocation; an abnormally unclosed old connection no longer permits the third preflight and instead asks the user to retry shortly
- Stopping and final release share a clearable owner so an abnormal session cannot reopen the gate until its actual deinit, avoiding premature release through independently captured background references

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 993/993 and a Release iOS-device-target build pass. A real `.strm` file completes twelve cycles of download and parsing, remote preflight, actual VLC playback, close, and recreation. **These are code and local STRM results only; third and subsequent Emby/115 sessions and background exit still require real-device acceptance**

## [TestFlight 2.0.0 (169)] - 2026-11-29

### Fixed

- Fix 168 getting stuck at “Connecting to media source” when reopening the same video. ms logs confirm the second preflight was never sent because the retirement gate incorrectly waited for full libvlc destruction, which can stall in input or audio threads
- Split retirement into input shutdown and final object destruction: media preflight waits in the background only for the old connection to close (with a five-second upper bound), while final deallocation runs independently on the serial background queue. `VLCKitPlayback.deinit` also schedules background retirement to prevent main-thread destruction when `stop()` was not explicit

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 991/991 and a Release iOS-device-target build pass. A regression verifies that the second preflight proceeds even when final deallocation is blocked, and twelve simulator playback cycles of the correct MKV pass. **These are code and simulator results only; second/third reopen and background exit still require real-device user acceptance**

## [TestFlight 2.0.0 (168)] - 2026-11-29

### Fixed

- Fix intermittent 401/403 on the third playback after two successful sessions. A controlled experiment confirms that 115 returns HTTP 403 `115 pmt 3-2` for a third same-source connection while two old media streams remain open; this is not a credential failure or an ms-cache bypass regression
- Add a playback retirement gate: each media preflight asynchronously waits for the previous C API playback session to finish stopping and destruction on the serial background queue, preventing old and new connections from overlapping. The main thread is not blocked, authentication retries are not increased, and Direct Play is unchanged

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 991/991 and a Release iOS-device-target build pass. The third and subsequent playbacks of the correct MKV succeed, including twelve close-and-reopen cycles after actual playback starts. Three or more consecutive real-device sessions remain subject to user acceptance

## [TestFlight 2.0.0 (167)] - 2026-11-28

### Fixed

- Address the `_Block_release → libvlc_media_player_destroy` watchdog still reproduced on 166 by introducing a lightweight `LibVLCPlayer` Objective-C wrapper around the libvlc C API. `VLCMediaPlayer` is no longer created, removing its `VLCEventsHandler`/delegate Block ownership path; playback state is polled instead
- Use `libvlc_media_player_stop_async` on the main thread and perform final synchronous stop/release only on the dedicated background queue. Rendering, tracks, subtitles, resume, MPEG-TS rebuilding, and Direct Play behavior are preserved

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 991/991 and Debug/Release iOS-device-target builds pass. The correct MKV source completes twelve close-and-reopen cycles after actual playback starts. Real-device background exit still requires user acceptance; this is not presented as a guaranteed final fix

## [TestFlight 2.0.0 (166)] - 2026-11-28

### Fixed

- Fix the repeated-playback 401/403 still seen on 165: ms 302 responses can return the same cached, invalid 115 direct URL. The second resolution now adds a random `_um_retry` query parameter to bypass the ms cache and obtain a fresh redirect while preserving the original media parameters
- Keep the fallback limited to one retry and continue reporting persistent failures. Credentialed sources are excluded; Direct Play and existing authentication behavior remain unchanged

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 991/991 and an iOS-device-target build pass. The correct MKV source corresponding to the real-device report completes twelve close-and-reopen cycles after actual playback starts; the original real-device sequence remains subject to user acceptance

## [TestFlight 2.0.0 (165)] - 2026-11-28

### Fixed

- Address intermittent 401/403 responses when reopening a remote STRM immediately after closing playback: sources without media-server credentials now rerun source resolution once after the first authentication failure to obtain a fresh redirect
- Limit the fallback to exactly one retry and continue reporting persistent failures. Emby proxy sources and credentialed sources such as WebDAV do not trigger it; Direct Play and existing authentication behavior remain unchanged

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 991/991 and an iOS-device-target build pass. Twelve consecutive playback cycles of the same Toy Story 5 STRM also pass; the real-device Play → Close → Immediately Reopen sequence remains subject to user acceptance

## [TestFlight 2.0.0 (164)] - 2026-11-28

### Fixed

- Address the `_Block_release → libvlc_media_player_destroy` main-thread watchdog still reproduced on 163 by draining main-queue blocks already pending at player retirement before transferring the final app reference to the background release queue
- Add a regression covering final release with a pending main-queue block. VLCKit event threading, Direct Play, transcoding, and subtitle behavior are unchanged

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 989/989, an iOS-device-target build, and twelve real-MP4 destroy/recreate cycles pass. The handoff covers already queued main-queue blocks; real-device exit behavior remains subject to user acceptance

## [TestFlight 2.0.0 (163)] - 2026-11-28

### Fixed

- Address VLCKit watchdog crashes during playback exit or backgrounding by actively retiring players for background release instead of destroying them on the main thread. Stopping no longer allocates an unused replacement; the next playback creates one on demand
- Validate both player identity and session generation for callbacks, use an independent session for subtitle-encoding restarts, and invalidate stale resolver requests immediately on retry, source changes, and track changes
- Cancel pending first-layout playback on view teardown and startup timeout so dismissed sessions cannot restart or leave audio running

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 988/988 and an iOS-device-target build pass. Twelve real-MP4 destroy/recreate cycles during playback also pass; real-device watchdog and background-exit behavior remain subject to user acceptance

## [TestFlight 2.0.0 (162)] - 2026-11-28

### Changed

- Collapse single-movie folders so tapping opens the movie detail directly instead of an intermediate one-row directory; Back returns straight to the movie-library poster grid
- Flatten only when the server reports exactly one item and that item is a Movie. Multi-item and special folders, series directories, and library roots remain unchanged

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 983/983 and an iOS-device-target build pass. Real-device navigation remains subject to user acceptance

## [TestFlight 2.0.0 (161)] - 2026-11-28

### Added

- Added unified movie, series, season, and episode detail pages with backdrops, larger posters, ratings, content ratings, runtimes, overviews, genres, credits, cast, Play, Resume, Start from Beginning, and media-version selection
- Use Emby/Jellyfin MediaSources and MediaStreams to show container, size, bitrate, resolution, codec, frame rate, HDR, audio, and subtitle details. Missing server metadata is identified honestly instead of inferring video quality
- Series details include season switching and 16:9 episode artwork while preserving the selected season after playback. Home posters, list thumbnails, and grid artwork are larger and sharper

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 981/981, an iOS-device-target build, and UI checks against real Emby data pass. Real-device playback and version switching remain subject to user acceptance

## [TestFlight 2.0.0 (160)] - 2026-11-28

### Fixed

- Configuration backups now include Emby/Jellyfin servers, user selections, per-directory sorting, and per-server API keys instead of only polling and appearance preferences
- Added dashboard layout, share/file sorting, and App Lock settings. Future UserDefaults configuration and Keychain credentials are included by default without another allowlist entry
- Configuration changes automatically trigger a debounced upload, and restores immediately refresh media configuration and player state
- Search history, playback progress, and the License binding cache remain excluded. Backups contain secrets and use WebDAV authentication, not encryption

### Notes

- Native app only; Web only adds compatible backup-field types with no runtime behavior change. Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 973/973 and Vitest 1954/1954 pass, together with lint and a production build. Real-device full backup and restore remain subject to user acceptance

## [TestFlight 2.0.0 (159)] - 2026-11-28

### Changed

- Removed the duplicate Features & Services WebGUI-address editor. The address is now maintained only under Current Server → Edit Server
- Editing or clearing only the WebGUI address no longer requires another App/API connection test. Server URL or API Key changes still require verification
- WebGUI-only saves preserve the existing no-connection-rebuild update path, avoiding unnecessary data-request refreshes

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.15, with no server deployment or install-script rerun needed
- Full native XCTest 966/966 and Vitest 1954/1954 pass, together with lint and an isolated-directory production build. Real-device settings editing remains subject to user acceptance

## [1.5.15] - 2026-11-28

### Fixed

- Rerunning the installer with an existing `apikey` now preserves it by default instead of prompting or overwriting it. First-time installation is unchanged, and only an explicit `--reset-key` rotates the key, preventing upgrades from breaking host authorization on Web or native devices

### Changed

- Native host-agent 401/403 responses now show API Key Mismatch with a direct Edit Server action instead of appearing unavailable or upgradable
- Connection checks separate GraphQL and host-agent authorization. A missing or unavailable host agent no longer blocks saving for free features

### Notes

- Coordinated with TestFlight 2.0.0 (158). compose-api only updates the installer's key-preservation policy and version number; v1.5.14 hosts can synchronize in place
- Full native XCTest 965/965 and Vitest 1954/1954 pass, together with lint, production build, and release-manifest verification. Real-device authorization recovery remains subject to user acceptance

## [TestFlight 2.0.0 (158)] - 2026-11-28

### Changed

- Host authentication failures now show API Key Mismatch and link directly to Edit Server for key recovery
- Connection checks distinguish GraphQL from host-agent authorization, so a successful GraphQL check no longer implies host-agent acceptance

### Notes

- Coordinated with Web/Docker and compose-api v1.5.15. All 965 native XCTest cases pass; real-device authorization recovery remains subject to user acceptance

## [1.5.14] - 2026-11-28

### Changed

- Simplified manual upgrades across the native app and Web: Docker updates point to the native container detail, while legacy host agents offer a single copyable pinned-version upgrade command
- The copied command uses a fresh temporary directory instead of reusing an old installer's `api.php`, preserves the existing API key, and enables in-app synchronization for later releases

### Notes

- Coordinated with TestFlight 2.0.0 (157). compose-api only advances `APP_VERSION` to 1.5.14 and adds no host functionality; v1.5.13 hosts can synchronize in place
- Full native XCTest 961/961 and Vitest 1952/1952 pass, together with lint and production build checks. Real-device copy and terminal execution remain subject to user acceptance

## [TestFlight 2.0.0 (157)] - 2026-11-28

### Changed

- Replaced the legacy host-agent instructions with one Copy Upgrade Command button, using a fresh temporary directory and pinned installer while preserving the existing API key
- Docker updates now point directly to the native container detail instead of showing multiple Compose or verification commands

### Notes

- Coordinated with Web/Docker and compose-api v1.5.14. All 961 native XCTest cases pass; real-device copy and terminal execution remain subject to user acceptance

## [TestFlight 2.0.0 (155)] - 2026-11-28

### Changed

- Renamed the Shares tab and page to Storage, clarified the Shares / Disks categories, and aligned global-search wording
- Reworked share and disk rows with names, comments, used / total / free capacity, and usage bars. Added first-load skeletons, non-blocking stale-data warnings with retry and last-updated time, and partial pool-failure status
- Added a dedicated share model that preserves comments and capacity fields while decoding legacy snapshots. Shares and pools now load concurrently without introducing polling

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.13, with no install-script rerun needed
- All 952 native XCTest cases and the generic iOS unsigned build pass. Light, dark large-text, and small-screen layouts were checked; real-device online refresh and interactions still require validation

## [TestFlight 2.0.0 (154)] - 2026-11-28

### Changed

- Library cards now use 16:9 landscape artwork, showing banners without cropping and fixing image overflow and card overlap

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.13. All 948 native XCTest cases pass

## [1.5.13] - 2026-11-27

### Changed

- Unified the confirmed orange full-bleed brand artwork across the native app icon, Web favicon and PWA icons, Capacitor icon and splash screens, and the public deployment repository. Native icons retain the standard full-bleed source so iOS applies its continuous rounded mask
- Continue Watching now shows one card per series, using the series name and poster with the latest resumable episode as the subtitle. Tapping still resumes that episode directly; movies remain individual entries

### Notes

- Coordinated with TestFlight 2.0.0 (149). compose-api only advances `APP_VERSION` to 1.5.13 and adds no host functionality; v1.5.12 hosts can synchronize in place without manually rerunning the install script
- Full native XCTest 948/948 and Vitest 1951/1951 pass, together with lint and production build checks. Real-device Continue Watching and icon appearance remain subject to user acceptance

## [TestFlight 2.0.0 (149)] - 2026-11-27

### Changed

- Continue Watching collapses multiple episodes from the same series into the most recently played entry. Cards show the series title and poster, retain the episode number and title as secondary text, and continue to resume playback directly
- Updated the app icon to the confirmed orange design with no white outer corners; iOS applies the native continuous rounded mask

### Notes

- Coordinated with Web/Docker and compose-api v1.5.13. All 948 native XCTest cases pass; real-device series grouping, direct resume, and icon rendering still require validation

## [1.5.12] - 2026-11-27

### Changed

- Reorganized native Settings into seven groups with a unified Pro entry, consistent credential save/validate/clear flows, and a dedicated host-agent subpage with backend status. Polling and appearance preferences are now included in automatic backups
- Configuration restore now performs a complete preflight and transactional commit/rollback, rejects invalid versions, IDs, and URLs, and uses safe cache paths

### Security

- Connection tests are bound to the validated snapshot. Keychain writes and deletions are verified by reading them back, with recovery on failure
- Nginx `/config/` now makes only GET/OPTIONS requests to the exact `settings.json` path public. All other configuration, including License device/activation records and `app-backup`, requires DAV authentication by default. Backups contain secrets and are protected by WebDAV authentication, not encryption

### Notes

- Coordinated with TestFlight 2.0.0 (145). compose-api only advances `APP_VERSION` to 1.5.12 and adds no host functionality. Hosts on v1.5.11 can synchronize in place without manually rerunning the install script
- Full native XCTest 943/943, the latest targeted suite 59/59, and Vitest 1951/1951 pass. Simulator checks cover light/dark appearance and large text; real-device interactions remain subject to user acceptance

## [TestFlight 2.0.0 (145)] - 2026-11-27

### Changed

- Reorganized Settings into seven groups, unified the Pro entry and credential save/validate/clear behavior, and moved host-agent controls and status into a dedicated subpage
- Added polling and appearance preferences to automatic backups

### Security

- Bound connection tests to validated snapshots, with Keychain write/delete read-back verification and failure recovery
- Added complete configuration-restore preflight, transactional commit/rollback, rejection of invalid versions/IDs/URLs, and safe cache-path handling

### Notes

- Coordinated with Web/Docker and compose-api v1.5.12. compose-api only advances `APP_VERSION` and adds no host functionality; v1.5.11 hosts can synchronize in place without manually rerunning the install script
- Full native XCTest 943/943, the latest targeted suite 59/59, and Vitest 1951/1951 pass. Simulator checks cover light/dark appearance and large text; real-device interactions remain subject to user acceptance

## [TestFlight 2.0.0 (144)] - 2026-11-27

### Changed

- Newly Added now collapses episodes with the same `SeriesId` into one series card instead of listing every episode. Cards use the series name and poster, open the series for season/episode selection, and leave movies as individual entries
- Items are sorted by `DateCreated` before series deduplication, so each show's position reflects its newest added episode. Orphan episodes without series identity no longer occupy standalone cards

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.11, with no install-script rerun needed
- All 924 native XCTest cases pass. Real-device series grouping, ordering, and navigation against actual Emby/Jellyfin servers still require validation

## [TestFlight 2.0.0 (143)] - 2026-11-27

### Fixed

- Newly Added episodes now prefer series posters and fall back to season posters instead of prioritizing episode video-frame thumbnails. Movies and series continue to use their own artwork
- Artwork cache identities use the selected series or season item and tag. Continue Watching retains its independent season-first, series-fallback behavior

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.11, with no install-script rerun needed
- All 923 native XCTest cases pass. Real-device Newly Added artwork and fallback ordering against actual Emby/Jellyfin servers still require validation

## [TestFlight 2.0.0 (142)] - 2026-11-27

### Changed

- Reorganized the native player home into Libraries, Continue Watching, and Newly Added, each horizontally scrollable. Libraries now contain entry cards only rather than previews of every library's contents
- Newly Added merges items across libraries by `DateCreated`, sorts newest first, deduplicates them, and shows up to 20 entries in one row instead of separate per-library rows
- Continue Watching retains its progress bar while episodes prefer season posters and then series posters over episode video frames. Artwork cache identities use the selected artwork item and tag

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.11, with no install-script rerun needed
- All 921 native XCTest cases pass. Real-device layout, cross-library ordering, and season/series poster fallback against actual Emby/Jellyfin servers still require validation

## [1.5.11] - 2026-11-27

### Added

- Native App and Web Settings can now synchronize the Pro host agent. They download only a pinned official release, verify every file with SHA-256, install through an independent background worker, preserve the API-key hash and License receipt, and provide logs plus request-ID recovery after disconnects
- Host upgrades add pre-install backups, version/live-file verification, rollback on failure, downgrade prevention, and release manifests covering both the installer and every payload file

### Fixed

- Unexpected Web activation errors now roll back and always clear the busy state. Host-agent authorization failures show a visible warning and a link to host synchronization instead of being silently ignored
- Settings now labels `capabilities.appVersion` as the host-agent version rather than implying it is the running Docker image version

### Notes

- Coordinated with TestFlight 2.0.0 (141). Initial installation still requires root in the Unraid web terminal or SSH. A v1.5.10 or older host agent must be manually updated to v1.5.11 one final time; later releases can synchronize in place

## [TestFlight 2.0.0 (141)] - 2026-11-27

### Added

- Native Settings can synchronize the Pro host agent from a pinned official release, with full-package SHA-256 verification, preserved API-key/License credentials, progress logs, request-ID recovery, and clear failure or indeterminate-outcome states

### Changed

- Coordinated with Web/Docker and compose-api v1.5.11. Settings now identifies `capabilities.appVersion` as the host-agent version, not the running Docker image version

### Notes

- Initial installation still requires root in the Unraid web terminal or SSH. A v1.5.10 or older host agent must be manually updated to v1.5.11 one final time before later releases can synchronize in place

## [TestFlight 2.0.0 (140)] - 2026-11-27

### Added

- Added background audio with an independent audio session, interruption resume rules, headphone-unplug pause, route-change handling, and safe recovery after audio-service resets. The app declares only the `audio` background mode
- Added music playback queues for WebDAV audio in the current folder and currently loaded Emby/Jellyfin audio, with sequential/shuffle playback, list/single-track repeat, previous/next, automatic advance, seek, resume, and lock-screen queue commands
- Added audio-specific Now Playing metadata and artwork, plus Emby/Jellyfin Started, Progress, and Stopped reporting for music

### Changed

- Kept video playback on the existing player and original-quality Direct Play path. No automatic remux, transcode, bitrate reduction, or subtitle burning is introduced
- Music queues contain only currently loaded audio; directory refreshes cannot replace an active queue, and changing server credentials closes the music player

### Fixed

- Saving progress and stopping the old reporter now happen before changing tracks. Progress cannot be saved or reported against a new track before its stream is bound
- Decoder failures are visible and retryable in the music player, abnormal endings do not trigger automatic advance, and audio with initially unknown duration can resume after its real duration becomes available

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.10, with no install-script rerun needed
- PiP is not included. Real-device background audio, interruption, Bluetooth/route, lock-screen, and continuous music playback validation remains required

## [TestFlight 2.0.0 (139)] - 2026-11-27

### Added

- Rebuilt the native Emby/Jellyfin media center with Continue Watching, latest items per library, library cards, list/poster layouts, resilient artwork loading, and episode-to-series poster fallback
- Added lock-screen and Control Center metadata and artwork, explicit play/pause, 15-second skip controls, and seek commands for media that reports seek support. Player lock also blocks system remote commands

### Changed

- Directory snapshots now restore instantly and refresh online while remaining isolated by server, user, directory, and sorting. Cached entries exclude media paths and remote STRM sources; playback still requires a fresh authorized source
- Direct Play keeps the URL, container, credentials, media-source ID, and reporting session bound to one selected source. Users can retry or manually choose another original-quality source with a fresh session and video canvas; no automatic remux, transcode, bitrate reduction, or subtitle burning is introduced

### Fixed

- Remote playback failures now distinguish authentication, missing sources, HTTP errors, empty responses, and JSON/XML/HTML error documents, including responses with generic or missing MIME types
- Prevented stale home loads, directory pages, artwork requests, and remote commands from affecting a newer server, sort order, playback source, or dismissed player

### Notes

- Native app only; Web, Docker, and compose-api remain at v1.5.10, with no install-script rerun needed
- Background audio, Picture in Picture, and music queues are not included. Real-device lock-screen, Bluetooth, media-source, and weak-network playback validation remains required

## [1.5.10] - 2026-11-27

### Fixed

- Docker “installed” states in the app store now use only actual running or stopped containers, matched precisely by container name or image repository. Leftover user templates and community templates no longer count as installed; plugin `.plg` detection is unchanged

### Changed

- Coordinated with TestFlight 2.0.0 (138). **Re-run the host install script after upgrading** to deploy the compose-api installation-state fix

## [TestFlight 2.0.0 (138)] - 2026-11-27

### Fixed

- Emby/Jellyfin Started reports now retry within a fixed limit. Progress retains only the latest pending position on weak networks, while closing or retrying playback terminates the old session and prioritizes Stopped without queued progress or duplicate stops
- Remote media Range probes read at most one byte instead of aggregating a large response when a server ignores Range. Cross-origin redirects no longer forward media-server or WebDAV credentials, and playback reports expose the player's real seek capability

### Changed

- Removed the duplicate App Store entry from the container overview; the Settings entry and its free/Pro routing remain unchanged
- Coordinated with Web/Docker and compose-api v1.5.10. **Re-run the host install script after upgrading**

## [1.5.9] - 2026-11-23

### Added

- Native one-click updates now cover every updatable Docker container: standalone containers, compose.manager stacks, and external Compose projects such as `videodock`. External projects are discovered from live Docker labels and updated once per project with their original project name, working directory, and ordered Compose files
- Update confirmation separately lists standalone containers, compose.manager projects, and external Compose projects with their pending members. Compose projects clearly warn that other services in the same project may also restart
- External Compose updates add project-level asynchronous jobs, progress logs, request-ID recovery, active-job attachment, and immediate update-badge refresh using the complete Compose configuration

### Security

- External Compose updates never fall back to standalone container updates. The server derives project paths from live labels, validates the expected container ID and Compose specification before and after pulling, and rejects client-supplied paths or commands
- Project locks remain held while queued workers cannot be proven to have exited. Discovery failures stop update preparation instead of misclassifying Compose containers as standalone, and indeterminate outcomes remain `unknown`

### Changed

- Coordinated with TestFlight 2.0.0 (137). **Re-run the host install script after upgrading** to deploy the new external Compose API and update-status support

## [TestFlight 2.0.0 (137)] - 2026-11-23

### Added

- “Update All” and selected-container updates now include standalone Docker, compose.manager, and external Compose containers, with a categorized pre-update list and one execution per Compose project
- Container details update the owning external Compose project instead of offering an invalid standalone update. Progress, logs, success/failure/pending summaries, and job reattachment use the same project classification

### Fixed

- Active external Compose jobs can be reattached by project even while their anchor container is being recreated; jobs that finish during reattachment return their real terminal result
- Coordinated with Web/Docker and compose-api v1.5.9. **Re-run the host install script after upgrading**

## [1.5.8] - 2026-11-23

### Fixed

- Support Unraid 7.4 renaming `flashGuid` to `flashGUID` while retaining compatibility with the legacy field. Pro re-authorization no longer falsely reports that the local Unraid identity is unreadable, which previously blocked “Update All” and other Pro actions before execution
- Device binding still uses the SHA-256 hash of the same GUID, with unchanged license verification and offline rules. This is a compose-api backend fix with no native app feature changes; **re-run the host install script after upgrading**

## [TestFlight 2.0.0 (136)] - 2026-11-23

### Changed

- Dashboard CPU, GPU, memory, network, disk, and Parity cards can collapse into single-line summaries while retaining their key values. Tap the title row or use the long-press menu to toggle a card
- Collapsed states persist independently for each card. All cards remain expanded by default, while “Reset Layout” restores both the default order and expanded states; existing detail expansion states are preserved
- Collapsing is visual only: polling is unchanged, disk details are not fetched, and sleeping disks are never spun up. VoiceOver hints and Reduce Motion are supported
- Dashboard cards are now organized into independent source files with shared trend and detail components, preserving the existing interface and behavior
- Native app only; Web, Docker, and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (135)] - 2026-11-23

### Changed

- The dashboard now supports pull-to-refresh through the same data path as toolbar refresh and error retry. Regular refreshes do not fetch disk details or spin up sleeping disks
- The disk card now explains its unloaded state and provides a “Fetch Disk Details” button instead of a blank placeholder; spinning up disks still requires separate confirmation
- Coordinated with Web/Docker v1.5.7. **Re-run the host install script after upgrading** to enable the GPU sampling optimization

## [1.5.7] - 2026-11-23

### Changed

- GPU metrics now use a shared four-second cache, preventing Intel/NVIDIA sampling commands from starting on every one-second live poll. Intel model detection is cached per process, while CPU power and memory remain live
- The Web container summary removes the duplicated running count from its title; the ring and legend continue to show utilization and per-state totals
- Coordinated with TestFlight 2.0.0 (135). **Re-run the host install script after upgrading** to deploy the updated compose-api

## [TestFlight 2.0.0 (134)] - 2026-11-23

### Fixed

- Container updates, lifecycle actions, parameter editing, and batch jobs now exclude each other at the final execution layer. Each batch retains its original server client and configuration generation, stopping remaining mutations and refreshes after a configuration change
- Compose and standalone containers publish update results incrementally. Lost responses, timeouts, and undispatched items remain neutral “outcome pending” states instead of false failures or conflicts
- Compose detail, log, and YAML-save requests consistently escape special stack names. VM state matching trims and lowercases input, while log sessions rebuild after server configuration changes

### Changed

- Containers, Compose, and VMs share neutral cards, 42pt icons, tappable summary filters, and resilient long-text layouts. Non-editing rows support VoiceOver activation, while summary cards and badges reflow for large text
- Native app only; Web, Docker, and compose-api are unchanged, with no install-script rerun needed

## [1.5.6] - 2026-11-23

### Security

- Standalone Docker updates now carry `expectedId/requestId` and persistent job state. Identical requests recover the original job, while the server rechecks container identity, Compose ownership, runtime state, and template revision before and after pulling
- Update workers run in a separate process group with atomic status and result writes. Orphaned locks are reclaimed only after the entire group exits, and an indeterminate terminal state is reported as `unknown` rather than false success or failure

### Fixed

- After timeouts, network failures, 5xx responses, or cancellation, the native app recovers with the original `requestId` instead of replaying PUT. Legacy-backend fallback, active-job conflicts, and identity/Compose conflicts are now strictly distinguished
- Single and batch updates expose a neutral “outcome pending” state, so lost responses and final polling timeouts are not counted as successful or definitively failed updates

### Changed

- Existing clients, workers, and the original `log/running/result` response remain compatible; container parameter editing shares the same orphaned-job recovery
- Coordinated with TestFlight 2.0.0 (133). **Re-run the host install script after upgrading** to deploy the updated compose-api

## [TestFlight 2.0.0 (133)] - 2026-11-23

### Fixed

- Container details, multi-selection, and one-click updates now share Compose ownership decisions, preventing Compose-managed containers from entering the standalone Docker update path
- Container logs now handle unavailable cursors, foreground/background lifecycle changes, and a 3,000-line retention limit. Lost update responses recover through the original request ID without repeating the update

### Changed

- The base container list appears first while update checks and icons load in parallel. State filtering now intersects with search, and rows use stable name/ID ordering
- The multi-selection bar shows the visible selected count with large-text-friendly actions, the overview adds a Community Applications shortcut, and Compose details explain parameter-editing limitations
- Update outcomes include a neutral pending state, with unknown results counted separately in batch summaries
- Coordinated with Web/Docker v1.5.6 and the updated compose-api. **Re-run the host install script after upgrading**

## [1.5.5] - 2026-11-23

### Changed

- Web container selection is now entered explicitly, with consistent loading skeletons, filtered empty states, cached-data errors, and long-text layouts across containers, Compose, and VMs; the batch toolbar remains safe-area aware
- Update tasks distinguish complete success, partial completion, and failure, collapse lengthy error details by default, and report batch execution versus image updates accurately
- Coordinated with TestFlight 2.0.0 (132). **Re-run the host install script after upgrading** to align compose-api release metadata

## [TestFlight 2.0.0 (132)] - 2026-11-23

### Fixed

- Container and VM batch controls now use the system safe area instead of overlapping the floating iOS 26 tab bar; filtered empty states are no longer obscured by the tab bar
- Refresh errors and cached-data context remain visible when filtering returns no rows, and batch actions target only visible rows that remain selected

### Changed

- The existing container/Compose/VM selection menu is retained, with improved narrow-screen layouts for long Compose names, mixed states, failure records, and VM UUIDs
- Update tasks distinguish complete success, partial completion, and total failure, collapse lengthy error details, and honor Reduce Motion for explicit animations
- Coordinated with Web/Docker v1.5.5. **Re-run the host install script after upgrading** to align compose-api release metadata

## [1.5.4] - 2026-11-23

### Fixed

- Container batch actions now exclude selections hidden by filtering. Docker auto-start and creation fields survive list/detail mapping, stats recover after failed polls, and concurrent row actions retain independent loading states
- Live container logs de-duplicate in-flight polls and ignore responses from closed or replaced sessions, preventing stale log updates

### Changed

- Containers gain URL-synchronized keyboard-accessible tabs, separate Docker/VM freshness, search empty states, Compose loading skeletons, a safe-area-aware sticky batch toolbar, and larger touch targets
- Image update checks and icon loading run in parallel, while memoized log lines avoid repeatedly parsing unchanged ANSI content. Selection, tabs, batch actions, and update tasks are separated into focused components and hooks
- Web/Docker UI release; native app features are unchanged. **Re-run the host install script after upgrading** to align compose-api release metadata

## [TestFlight 2.0.0 (128)] - 2026-11-22

### Added

- Settings → About now distinguishes **unRAID-Mobile App** from **unRAID-Mobile Docker**, showing the installed App and host-agent/Docker versions separately
- An older Docker/backend release shows an update-available notice with manual upgrade steps. App updates do not update Docker automatically; updating the container and re-running the host install script are both required
- Legacy backends without a version field are identified as upgradeable, while network failures do not create false update notices and newer backends never prompt a downgrade

### Changed

- Coordinated with Web/Docker v1.5.3 and the updated compose-api. **Re-run the host install script after upgrading**

## [1.5.3] - 2026-11-22

### Added

- Web and native About sections now show the App version and the actual Docker/host-agent version independently, with an update-available state when the backend is older than the App's companion release
- Manual guidance covers updating the container, re-running `install-compose-api.sh`, and refreshing to confirm the version. Missing legacy version fields, unavailable network requests, and newer backends are handled distinctly
- compose-api `capabilities` now returns `appVersion`; the release script keeps this value, `package.json`, and the native companion Docker version synchronized before calculating the installer SHA-256

### Changed

- Web, TestFlight 2.0.0 (128), and compose-api are a coordinated release. **Re-run the host install script after upgrading**

## [TestFlight 2.0.0 (127)] - 2026-11-22

### Fixed

- Emby episode resume choices are no longer hidden by a local zero-position entry. Valid local positions retain priority, otherwise the server's PlaybackPositionTicks provides Resume / Start from Beginning
- Playback reporting waits until the resume choice is dismissed, preventing an initial zero position from clearing the server record. Progress is reported during playback, seeking, pausing and closing, and the current media list reloads after playback
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (126)] - 2026-11-22

### Security

- Added local compose-api signature verification and a machine-bound receipt for License authorization. The full key is sent only to the user's own Unraid host agent; the central service still receives only SHA-256 hashes of the key and flash GUID. First activation still requires central online binding, while local host-agent synchronization is best-effort and does not block other Pro features
- Added UI and Store enforcement for direct GraphQL container, VM and parity actions. Confirmation reads the latest authorization state, missing Providers fail closed, and free users no longer periodically request Pro CPU temperature

### Fixed

- Keychain save failures no longer report false activation success. Failed activation preserves the previous License and binding state, and a temporarily unavailable local host agent does not roll back other completed Pro activation
- Docker updates no longer repeat the GraphQL mutation after timeouts, network errors, 403, 502/503 or other ambiguous outcomes. Pro write requests now use a 20-second timeout to cover the host agent's initial central confirmation

### Changed

- Coordinated with Web/Docker v1.5.2 and the new compose-api. **Re-run the host install script after upgrading**. Older clients do not send the License header and receive 403 from Pro host-agent routes

## [1.5.2] - 2026-11-22

### Security

- compose-api now verifies the original License ECDSA signature, expiration and machine-bound receipt on Pro routes. Clients send the full License only to their own host agent; the central service continues to store hashes only
- First activation requires central online binding. Local host-agent synchronization is best-effort; establishing a receipt on a new host agent requires network access once, after which the local receipt and original key support offline verification while the signed expiration remains enforced

### Fixed

- Failed Web activation restores the previous License, state and binding cache instead of deleting the old authorization. A missing, legacy or temporarily unavailable host agent does not block other Pro features
- Single Docker updates fall back to GraphQL only when the host agent explicitly lacks the new action. Timeouts, network errors, 403, 502/503 and business errors no longer repeat updates; Pro write timeouts include central-confirmation headroom

### Changed

- Web, TestFlight 2.0.0 (126) and compose-api are a coordinated release. **Re-run the host install script after upgrading**. Older clients receive 403 from Pro host-agent routes because they do not send the License header

## [TestFlight 2.0.0 (125)] - 2026-11-22

### Fixed

- Targeted devices where build 124 still froze on the target frame after MPEG-TS seeks while audio continued. Affected streams can have large PTS/DTS reordering gaps that make VLC repeatedly discard decoded frames as late; the TS avformat software-decode path now allows late video frames instead of dropping them
- Kept the player and canvas restart behavior from build 124 for TS seeks. MP4, MKV and other containers retain their existing output and in-place seek behavior
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (124)] - 2026-11-22

### Fixed

- Addressed devices where build 123 still left MPEG-TS seeks frozen on the target frame while audio continued. The avformat software-decode path now destroys and recreates the entire VLC player and video canvas instead of replacing only the media input; delayed state and timeline callbacks from the old player are isolated
- TS seeks preserve play/pause state, audio/subtitle track selections, external subtitles, playback rate and subtitle delay; MKV, MP4 and other containers keep in-place seeking
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (123)] - 2026-11-22

### Fixed

- Addressed MPEG-TS seeks where audio continued but the picture remained frozen. TS sources using the avformat software-decode path now reopen at the target time to rebuild demuxing, decoding and video output. Play/pause state, audio/subtitle track selections and external subtitles are preserved; MKV, MP4 and other containers keep in-place seeking
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (122)] - 2026-11-22

### Fixed

- Addressed remote Emby/STRM MPEG-TS playback on some devices where the timeline advanced after build 120 but the picture remained frozen. TS sources using the FFmpeg demuxer now use software decoding to avoid the VideoToolbox output compatibility issue; MKV, MP4 and other containers keep their existing decode paths
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (121)] - 2026-11-22

### Added

- Added Jellyfin alongside Emby in the native player. Settings → Media Servers selects the service type, while the existing Player tab provides libraries, artwork, user switching, original-stream Direct Play, resume positions and playback progress reports
- Jellyfin preserves reverse-proxy subpaths and uses the server root rather than appending Emby's API prefix. Existing Emby configurations, keychain credentials, server-specific preferences and local resume entries remain compatible

### Security

- Jellyfin API, artwork, playback and subsequent Range/seek requests use `Authorization: MediaBrowser Token="..."` instead of unsupported query or legacy header authentication. Remote STRM sources never receive the media server's authorization header

### Changed

- Server-side transcoding is still not included. Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (120)] - 2026-11-22

### Fixed

- Remote Emby/STRM MPEG-TS videos no longer stop after the first frame or report an early end on affected H.264 streams. Recognized TS sources use VLCKit's FFmpeg demuxer, including extensionless CDN URLs with generic MIME types, without transcoding or changing MKV/MP4 playback
- Playback that ends far before its known duration now surfaces a retryable error instead of silently appearing to complete

### Changed

- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (119)] - 2026-11-21

### Fixed

- Sort field and direction now persist independently per Emby server, user and directory. Libraries, series and seasons no longer overwrite one another, and each directory restores its own choice after navigation or app relaunch
- Series and season directories now default to ascending `IndexNumber`, preventing title sorting from scrambling episode order. The menu labels these options as season or episode number, while name, date added, premiere date and rating remain available per directory
- The global preference from build 118 is used only as a compatibility fallback for library roots, not for series or season directories

### Changed

- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (118)] - 2026-11-21

### Fixed

- Episode lists and playback titles now display season and episode numbers from `ParentIndexNumber / IndexNumber`, such as `S01E03 · Episode Name`; specials support `S00`, while missing numbers fall back to the original name
- Sort field and direction are no longer temporary view state. They persist independently per Emby server and user, then restore after changing folders or tabs and after relaunching the app

### Changed

- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (117)] - 2026-11-21

### Fixed

- Added a persistent red "Delete Server" button to each Emby server edit page because the list swipe action was unreliable on device. Confirmation removes only the local URL, user selection and API key, leaving the Emby server untouched

### Changed

- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (116)] - 2026-11-21

### Added

- Added multiple Emby servers with multiple users per server. Settings manages servers, independent API keys and default users, while the Player toolbar switches users grouped by server
- Switching reloads the selected library and remembers the last user for each server. Directories, artwork, pagination and playback reports all retain the same server and user context

### Security

- Each server's API key is stored separately in the device keychain, and removing a server clears only its own credential. Existing single-server settings and credentials migrate automatically with failure fallback

### Fixed

- Local resume entries are isolated by stable server and user identities while remaining compatible with pre-upgrade records. Late responses cannot replace the current library after rapid switching, and completed playback clears both new and legacy resume keys
- Changing a server URL or API key requires user validation again. A changed remote Emby Server ID rebuilds local user identities to prevent resume mismatches

### Changed

- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (115)] - 2026-11-21

### Changed

- Promoted the Emby library to a dedicated Player tab in the bottom navigation and removed the duplicate Emby entry from Shares. Emby server configuration remains available in Settings
- Moved System Logs into Settings → Logs alongside Log Password. Notification details still open logs with their filter applied, while filtering, auto-refresh, line limits and export remain unchanged
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (114)] - 2026-11-21

### Fixed

- Fixed black screens for remote Emby STRM movies and episodes. Emby's proxy could return a 70-byte JSON error when the upstream required a User-Agent. Remote HTTP media now plays directly through VLCKit with redirect resolution, while local File media continues to use Emby streams

### Added

- Added name, date added, premiere date and community rating sorting with ascending/descending order to Emby directories, using server-side sorting and preserving the selection across pagination

### Changed

- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (113)] - 2026-11-21

### Added

- Added a native Emby player with server validation, API-key authentication and Emby user selection in Settings, plus direct library access from the Shares toolbar menu
- Browse libraries, movie folders and series/seasons/episodes with pagination and artwork. Original-stream Direct Play reuses the existing VLCKit audio, subtitle, rate, fullscreen and lock controls
- Load resume positions from Emby or the device and report playback start, progress and stop events to Emby

### Security

- Emby API keys are stored only in the device keychain and are excluded from configuration backups and project files

### Changed

- Emby server-side transcoding is not included. Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (112)] - 2026-11-21

### Fixed

- Restored standard left-aligned large titles in Containers and Shares and replaced the unreliable title hit area with dedicated toolbar dropdown buttons. Switching between Containers / Compose / VMs and Shares / Disks is verified through UI interaction tests

### Changed

- Logs now places Refresh in the toolbar and Auto refresh / Jump to top / Alerts in an adjacent options menu, removing the persistent horizontal control row. Filtering, source and size information, line limits, export, and alert banners are preserved
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (111)] - 2026-11-21

### Changed

- Replaced the persistent segmented controls in Containers and Shares with navigation-title menus, reclaiming vertical space for lists and search. Containers switches between Containers / Compose / VMs, while Shares switches between Shares / Disks
- Added a visible dropdown indicator while preserving search, sorting, refresh, batch actions, and existing navigation
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (110)] - 2026-11-21

### Fixed

- Added the current video track's nominal bitrate to the player control summary. Only an explicitly supplied track value is shown; missing values are omitted rather than replaced with input or Demux aggregate bitrate
- Shortened VLCKit's verbose codec descriptions for readability, for example `H264 - MPEG-4 AVC (PART 10)` now appears as H.264 and `MPEG AAC AUDIO` as AAC
- Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (109)] - 2026-11-21

### Added

- The player controls now show a compact media summary above the lower-left progress area: video resolution, codec and frame rate, plus the current audio track's codec, channels, language and nominal bitrate. Missing fields are omitted, audio changes update the summary, and input/Demux aggregate bitrate is never presented as audio bitrate
- Added playback-control locking with two-step unlocking. Locking hides and blocks progress, playback, settings and close controls; tapping the video reveals only an unlock button, which hides again after five seconds of inactivity

### Changed

- The media summary uses a lightweight cache populated after playback starts and refreshed only when tracks change, rather than parsing on every progress update. Native app only; Web, Docker and compose-api are unchanged, with no install-script rerun needed

## [TestFlight 2.0.0 (108)] - 2026-11-21

### Added

- The native player controls now include media details showing video codec, profile/level, nominal bitrate, resolution, frame rate, audio/subtitle tracks, metadata, and live playback statistics, with the selected tracks highlighted
- The details panel supports half/full-screen presentation and moves into the playback settings menu on narrow screens. Statistics are read only while the panel is visible, and stale data is cleared on source changes or stop

### Changed

- Upgraded MobileVLCKit from 3.7.3 to the official stable 3.7.5 release with upstream security and crash fixes
- VLCKit 4.0's Dolby Vision Profile 5 support is not included, so MKV P5 color issues remain pending future playback-engine support. Web, Docker, and compose-api are unchanged

## [1.5.1] - 2026-11-21

### Fixed

- Automatic icons now support `file://` PNG/JPEG/WebP images in user Docker templates, fixing Unraid Mobile and other containers whose existing template icons were ignored
- Local icons are restricted to Unraid's standard `docker-icons` directories, validated by path, size, and actual image format, imported under content-derived hashes, and served through the existing API-key-authenticated endpoint without exposing host paths to Web or the app
- compose-api is updated, so **re-run the install script after upgrading**. Web and the existing TestFlight 2.0.0 (107) build use this fix automatically; no new native build is required

## [1.5.0] - 2026-11-21

### Added

- Web and native iOS now show application icons in Docker and Compose lists and details, using exact matches from user templates, community templates, Community Applications, and Dashboard Icons
- Compose stacks favor matching primary containers or services. Multi-service stacks share an automatically resolved icon only when every member resolves to the same value, preventing auxiliary Redis/Postgres containers from representing the whole stack
- Web Docker/Compose details now support custom HTTPS icons, local PNG/JPEG/WebP uploads up to 2 MB, and restoration of automatic matching. Settings persist on Unraid and sync to the app without changing templates or Compose files or recreating containers

### Security

- Uploads validate Base64, size, and magic bytes, use content-derived SHA-256 filenames, and are written atomically with mode 0600 for both configuration and image files
- Uploaded images are served only through strict local references with API-key authentication, MIME/size limits, and defensive response headers. External URLs never receive the API key

### Changed

- Icon enhancement and image failures no longer break Docker or Compose lists. Native snapshots remain backward compatible, and stale image responses are isolated across server or configuration changes
- compose-api is updated, so **re-run the install script after upgrading**. Native changes ship in TestFlight 2.0.0 (107)

## [1.4.9] - 2026-11-20

### Added

- Native iOS adds Pro parameter editing for standalone Docker containers through their Unraid user templates, covering basic settings, ports, paths, variables, devices, labels, and advanced runtime options
- Container edits run as recoverable background jobs with revision conflict protection, masked-secret preservation, original running-state retention, rollback, and extra-network restoration

### Changed

- Parameter edits use the official `xmlToCommand` path and reuse existing local images without pulling or upgrading them. Compose members, containers without user templates, Tailscale-specific containers, and renaming remain excluded
- compose-api is updated, so **re-run the install script after upgrading**. Native changes ship in TestFlight 2.0.0 (104)

## [1.4.8] - 2026-11-19

### Added

- Added free read-only Web text preview with safe plain-text rendering, a 1 MB limit, and UTF-8/UTF-16/GB18030 decoding. Expanded text support to NFO, common subtitles, lyrics, playlists, Dockerfile, and Makefile
- Expanded native previews with additional image, audio, and VLC video formats, plus RTF and Office documents through QuickLook; Web and native now recognize JFIF images and M4B audio

### Fixed

- Web video decode failures now show a clear message with a download fallback, and native QuickLook reports unsupported documents instead of leaving a blank preview

## [1.4.7] - 2026-11-19

### Fixed

- Upgrades from deployments that only have bcrypt hashes can now use empty placeholder secret files without resetting existing DAV/syslog passwords. Fresh installations with empty secrets and no existing credentials still fail closed
- The release test derives the expected bootstrap version from package.json, and re-running a release with an unchanged package version is now idempotent

## [1.4.6] - 2026-11-19

### Added

- Improved media previews, added Chinese subtitle rendering, and expanded file-type icons across Web and native iOS
- Added a separate host bootstrap that validates GraphQL and the API key before invoking the existing idempotent Pro agent installer

### Changed

- Consolidated deployment into one Compose file, one application image, and one long-running unprivileged container; removed the setup/router images, services, and release paths
- Retired multi-server mode across Web, Capacitor, and SwiftUI. Configuration backup and restore now retain only the active server while remaining compatible with legacy backup fields
- The main container now initializes bcrypt credentials and preserves existing settings without host privileges. The free version needs no third-party plugins; the Pro host agent requires only Compose Manager Plus and skips it when already installed

### Security

- Legacy Web multi-server migration now selects only an entry matching the current origin. Ambiguous credentials and sensitive backup uploads fail closed until the user explicitly confirms the connection

## [1.4.5] - 2026-11-18

### Added

- Add a persistent license activation service for first-activation server binding. New auto-bind Pro keys bind atomically to the current server's hashed Unraid flash GUID, accept repeated activation on the same server, and reject activation on other servers
- Web and native iOS now confirm the central binding before enabling Pro and retain only hashed binding data for matched-server offline recovery

### Changed

- The license issuer now generates only auto-bind keys, supports anonymous customer identifiers and per-key device limits, and appends complete keys to a local Git-ignored registry
- New Web and native iOS clients reject legacy pre-bound and unbound license payloads even when their signatures are valid; previously installed app versions must be upgraded to enforce this policy

### Security

- The activation service receives and stores only SHA-256 key and flash-GUID hashes. The signing private key, complete issued keys, raw GUIDs, and customer email addresses are not deployed to it

## [1.4.4] - 2026-11-16

### Fixed

- The Web alert popover heading now shows the unread count instead of the total alert count, so its number decreases together with the bell badge when alerts are marked read

## [1.4.3] - 2026-11-16

### Changed

- The Web alert badge now counts unread items: opening an alert marks it read and decrements the badge, while "Mark all read" clears the count without removing the alert history. Read state persists locally per server

## [1.4.2] - 2026-11-16

### Added

- Notification details now include a "Related logs" section: summary notifications such as Fix Common Problems, whose body only says where to look, inline the actual error lines from syslog (keywords derived per notification, OR-matched, newest first, fetched independently of the log page's maxLines cap), with one tap into the log page pre-filtered. Web alert popover offers the same entry via `/logs?filter=...`
- Notifications can be copied in full (title/subject/body/level/timestamp/link) for pasting into forum posts

### Fixed

- Notifications no longer push users out to a browser: native detail view and Web alert popover show the full body in place (no truncation, HTML tags stripped, line breaks preserved), and cards no longer deep-link wholesale into the WebGUI. "Open in WebUI" is now a secondary entry labeled as requiring login
- Native notification links now resolve relative/absolute URLs against the server address, fixing double slashes and malformed URLs from `base + link` concatenation
- Web `SERVER_META_QUERY` now fetches `description` so the top-bar alert popover can show the body at all; native alert/warning rows expand their body by default and the row icon now signals details

## [1.4.1] - 2026-11-15

### Changed

- Single-server Compose no longer starts or depends on the router; Web multi-server forwarding is opt-in through the `multi-server` profile. Nginx resolves the optional router on demand so its absence cannot block Web startup

## [1.4.0] - 2026-11-15

### Added

- Full-featured Compose now uses `setup + Web + router`: a one-shot privileged setup installs and verifies the host agent while Web stays unprivileged. The controlled router forwards GraphQL, WebSocket, Compose, files, DAV, and syslog only for administrator-registered `routeId + appUrl` pairs
- Web multi-server support adds per-server DAV/syslog credentials and isolates configuration, query caches, and cold-start seeds by target. Container updates safely fall back to GraphQL when compose-api is absent or temporarily unavailable

### Security

- Unknown routes, arbitrary upstreams, duplicate addresses, and missing credentials now fail closed. Fixed stale responses, stats streams, caches, transfers, and destructive confirmations crossing servers during switches, plus DAV rewriting for Host values with explicit ports

## [1.3.33] - 2026-11-15

### Changed

- CA installs no longer forge `$_POST` and include Unraid's `CreateDocker.php`. The CA template XML is edited in place and written as a `my-<name>.xml` user template, then created through the official `update_container` script — the same path already used for container updates, with a manual `docker pull` first for progress logs. The install now requires a writable user-template directory and `update_container`; `CreateDocker.php` is no longer needed

## [1.3.32] - 2026-11-15

### Added

- New compose-api `GET ?action=capabilities` endpoint reports Unraid/PHP versions, api.php hashes for the boot copy and the live copy, the boot-restore error log, and availability of 11 Unraid-internal dependencies. The Debug page gains a host-capabilities card that degrades affected features instead of failing at runtime, and `scripts/verify-host-compat.sh` runs the same checks on the host
- The install script supports `--local-only` so OS-upgrade recovery never downloads the older pinned release over local fixes, and download checksums can now be read from `compose-api/SHA256SUMS`

### Changed

- The boot-restore hook no longer fails silently: it creates the target directory, logs failures to `restore-error.log`, and uses begin/end markers with range deletion so repeated installs stay idempotent without touching other `go` lines

### Fixed

- deploy-stable.sh resolves the real remote path with `readlink -f` before rsync, because Unraid 7.4 ships rsync 3.5, which refuses to follow the nobody-owned `/mnt/user/appdata` symlink to `../cache/appdata`

## [1.3.31] - 2026-11-15

### Changed

- Native Dashboard now condenses CPU, GPU, memory, network, disk, and Parity cards to core percentages or network RX/TX rates with lightweight trends. Models, thermals, capacities, per-disk details, and Parity controls move into expandable details. Native changes ship in TestFlight 2.0.0 (87)

### Fixed

- File-index status and the index builder now detect stale build locks by checking both the PID and process command, clean up only abandoned lock and temporary files, and recover after crashes or reboots without interrupting active builds or touching the formal index. compose-api and the index builder are updated, so **re-run the install script after upgrading**

## [1.3.30] - 2026-11-07

### Added

- Native plugin details now include update notes. During update checks, compose-api extracts and caches newly added `CHANGES` entries from the updated `.plg`, with an explicit message when the author provides no notes. **Re-run the install script after upgrading**. Native changes ship in TestFlight 2.0.0 (85)

### Fixed

- Manually refreshing Containers now dismisses completed update-all and batch-update result panels while preserving progress and logs for running tasks
- Dashboard falls back to local version-only metadata when auxiliary GraphQL fields fail, avoiding transient page errors during unraid-api restarts or Mothership interruptions. Authentication, network, and core-query failures remain visible

## [1.3.29] - 2026-11-01

### Changed

- Replaces the app icon across all clients with an orange circular background, a bold dark U, and array status lights. The original Unraid-style bars are removed for better small-size recognition and visual distinction. Native changes ship in TestFlight 2.0.0 (82)

## [1.3.28] - 2026-10-31

### Added

- Native Dashboard adds live RAPL-based CPU power, System/Docker/VM/Cache memory breakdowns, and Intel/NVIDIA GPU cards with utilization, model, frequency, power, and engine details. Native changes ship in TestFlight 2.0.0 (65)
- Dashboard cards support persistent drag ordering, menu-based movement, and 80%–100% resizing
- compose-api adds the read-only `systemmetrics` endpoint, reading RAPL, memory cgroups, and GPU drivers without querying disk temperatures or waking sleeping disks. **Re-run the install script after upgrading**

### Changed

- Native network rates now use KB as the smallest unit and consistently display zero as `0 KB/s`, replacing the system formatter's `Zero bytes`

## [1.3.27] - 2026-10-31

### Changed

- Single and batch deletion on Web and native iOS now use direct `DELETE`. The five-second undo, trash writes, and restoration flow are removed, and confirmations explicitly state that deletion is irreversible. Native changes ship in TestFlight 2.0.0 (64)

### Fixed

- File search now excludes `.trash` and all its contents in both the app and backend. Existing trash entries disappear from old indexes, while realtime search and future index builds exclude them as well. compose-api and the index builder are updated, so **re-run the install script and rebuild the file index after upgrading**

## [1.3.26] - 2026-10-30

### Fixed

- Fixed missing trailing slashes on soft-delete destinations when batch-deleting folders on Web, keeping deletion and undo consistent with single-folder and native operations
- File and folder name searches no longer omit paths deeper than eight levels. Native also preserves query delimiters such as `&`, `+`, and `#` correctly; these changes ship in TestFlight 2.0.0 (61)
- Disk wake commands now run in parallel, with slow disks explicitly left pending. Fixed CA template numeric targets, official translation loading, same-URL installation recovery without a container, and final running-state validation. compose-api and the index builder are updated, so **re-run the install script and rebuild the file index after upgrading**

## [1.3.25] - 2026-10-27

### Added

- Web and native iOS add Community Applications browsing, search, categories, and details, plus HTTPS `.plg` plugin installation and official Docker template installation. Template URLs must match the current official feed; only new containers are allowed, and masked template defaults never reach the frontend
- Both clients add read-only/correcting Parity checks, pause, resume, cancel, and live progress, plus Pro reboot/shutdown actions with two-step confirmations. The backend uses an operation allowlist and auditing, and explicitly reports an unknown outcome when acceptance cannot be confirmed
- Both clients preview images, videos, and PDFs. Native uses QuickLook, on-demand thumbnails, and a background upload center with a persistent queue, a fixed background session, and cold-start task reconciliation
- Native adds an optional App Lock using Face ID, Touch ID, or the device passcode, with immediate privacy covering in the background. Native changes ship in TestFlight 2.0.0 (38)

### Fixed

- Fixed recurring Compose update badges caused by stale remote digests in the supplemental cache. Pull/rebuild now synchronizes both caches, with locking to prevent scans from overwriting updates
- Fixed stale disk snapshots overriding successful wake results. Explicit wake results take precedence, while post-action refresh, request generations, cross-server isolation, and asynchronous job reattachment are handled consistently
- Improved state consistency across notifications, logs, file indexing, configuration backup, upload completion, and license device identity. compose-api is updated, so **re-run the install script after upgrading**

## [1.3.24] - 2026-10-26

### Fixed

- Corrected Wake and Refresh targeting and messaging: every assigned, healthy sleeping array disk is included, covering data and parity disks across HDDs and SSDs. Unassigned or disabled disks and array-external cache/boot devices remain excluded. Sleeping SSDs are no longer skipped with a misleading no-target message. compose-api is updated, so **re-run the install script after upgrading**. Native changes ship in TestFlight 2.0.0 (37)

## [1.3.23] - 2026-10-26

### Added

- Web and native iOS add an explicit Wake and Refresh action. Normal refresh reads Unraid's cached data without actively spinning up disks; wake only targets sleeping array HDD data disks through official `emcmd cmdSpinup`, with a 30-second total wait and per-disk results. compose-api adds `diskwake` with strict disk selection, locking, preconditions, and auditing. **Re-run the install script after upgrading**

### Changed

- Native containers, VMs, Compose, files, notifications, and plugins now consistently open details for item management. Row ellipsis menus, long-press menus, and swipe actions were removed while multi-select, batch operations, and sorting/filtering toolbars remain. Native changes ship in TestFlight 2.0.0 (36)

## [1.3.22] - 2026-10-26

### Changed

- Web and native iOS Dashboard now summarize array data-disk capacity, used space, free space, and weighted utilization. Native disk details are collapsed by default, can be expanded on demand, and collapse again after a successful refresh. Native changes ship in TestFlight 2.0.0 (35)

### Fixed

- Fixed stale sleeping indicators after an explicit disk refresh. A non-waking lightweight status query now runs after disk details complete, so the latest sleeping/spinning state wins. compose-api is unchanged, so no install-script rerun is needed

## [1.3.21] - 2026-10-26

### Changed

- Unified the app icon across native iOS, Web/PWA, and Docker: the official Unraid red-orange gradient circle and white bar mark now include a bold phone-shaped U overlay. Native changes ship in TestFlight 2.0.0 (34). compose-api is unchanged, so no install-script rerun is needed

## [1.3.20] - 2026-10-26

### Added

- Web and native iOS add VM status overview/filtering, UUID-based static configuration, per-VM CPU/host RSS/Guest memory/disk/network trends, and incremental QEMU/libvirt logs with filtering, pause, and export. Native changes ship in TestFlight 2.0.0 (33)
- compose-api adds `vmstats` raw counters and `vmlog` byte-cursor reads; `vminfo` supports UUIDs and exposes firmware, machine type, template OS, and actual disk usage. **Re-run the install script after upgrading**

### Changed

- Improved VM batch-action skipping, per-item results, unified refreshes, stale-data visibility, foreground recovery, counter resets, and late-response handling while preserving the 60-second VM-list polling floor

## [1.3.19] - 2026-10-26

### Added

- Web adds Pro plugin management with dedicated lists/details, update checks, single/batch updates, HTTPS `.plg` install/removal, inline background jobs, per-item results, collapsible logs, and job reattachment. Settings shows counts and Dashboard only displays update reminders without adding background polling. compose-api is unchanged from v1.3.18, so no install-script rerun is needed

### Changed

- Unified task and dialog interactions across Web and native iOS: container, Compose, plugin, download, and upload jobs now show inline progress and logs; ordinary results appear in the page flow, destructive actions use native alerts or a unified Modal, and custom floating task cards, browser confirm/alert calls, and hand-written modal shells were removed. Native interactions ship in TestFlight 2.0.0 (32)

## [1.3.18] - 2026-10-26

### Added

- Native iOS (TestFlight 2.0.0 (31)) adds Pro plugin management: installed-plugin lists, manual update checks, single/batch updates, HTTPS `.plg` installation, and removal, with confirmations, search, background progress, per-item results, collapsible logs, and job reattachment
- compose-api adds plugin endpoints and a dedicated background worker. All writes serially invoke the official Unraid `plugin` CLI with URL/name validation, Min/Max compatibility checks, auditing, failure continuation, compose.manager removal protection, and backend self-recovery after its update. **Re-run the install script after upgrading**

## [1.3.17] - 2026-10-25

### Changed

- Introduced a minimal Unraid-orange app icon across iOS, Web/PWA, and Docker, combining a phone silhouette with a negative-space U; added 192px/512px PNGs, Apple home-screen artwork, and offline caching
- Native iOS (TestFlight 2.0.0 (30)) moves one-click updates into a collapsible bottom task panel with per-stack and standalone progress, results, and error summaries; single-container, Compose, and batch-update logs now share collapsible, internally scrolling, newest-first views

## [1.3.16] - 2026-10-25

### Fixed

- Fixed update omissions for images already present in the primary cache when its remote digest became stale. The background scan now independently rechecks all current images instead of only cache omissions. Fresh scan results take precedence, while stale or failed checks continue to fall back to the primary cache, preventing images such as msgo from being incorrectly reported as up to date. **Re-run the install script after upgrading**

## [1.3.15] - 2026-10-25

### Fixed

- Fixed permanent update-status omissions for Compose images absent from the webGui cache. A background scan now enumerates current container images, fetches missing remote manifest digests, merges the supplemental cache, and compares live local digests. Successful checks refresh after 24 hours while failures retry after 5 minutes; locking and atomic writes are included, and HTTP polling never waits synchronously on registries. **Re-run the install script after upgrading**

## [1.3.14] - 2026-10-25

### Added

- Added update-available counts and one-click updates to the Web and native iOS Containers pages. Standalone containers update in one batch, while Compose-managed containers are grouped by stack and pulled/rebuilt sequentially without duplicate updates; includes stage progress, per-stack failure continuation, and synchronized list refreshes
- Native iOS (TestFlight 2.0.0 (28)) now orders the Containers segments as Containers, Compose, and VMs so related views stay adjacent

## [1.3.13] - 2026-10-24

### Added

- Added a lightweight compose-api `networkinfo` endpoint that reads `/proc/net/dev` and `/sys/class/net` directly without executing external commands or touching block devices. The native iOS Dashboard prefers this endpoint so slow GraphQL network queries no longer block core requests, with automatic fallback for older hosts. **Re-run the install script after upgrading**

### Changed

- Native iOS (TestFlight 2.0.0 (26)): keep the Shares folder/disk segmented control fixed at the top; make container, directory, and system-log search fields consistently visible; add first-load, Chinese filter-empty, and corrected log-error states; bring download, upload, and alert buttons up to 44pt hit targets

## [1.3.12] - 2026-10-18

### Fixed

- Image downloads/previews on the Shares page returned 404: the nginx static-asset regex route matched before the /files prefix route, diverting authenticated image requests into the unauthenticated static block; the /files and /config/ prefix locations now use the `^~` priority modifier, which also closes a security bypass where the regex block served images without auth
- Responses under /config/ now carry `Content-Security-Policy: sandbox` and `X-Content-Type-Options: nosniff` headers, closing an attack surface where a same-origin HTML file uploaded via the backup/restore channel could execute scripts and read the apiKey (all consumers use fetch/DAV calls with no document navigation, so sandbox semantics are safe)

## [1.3.11] - 2026-10-17

### Changed

- Log polling is now adaptive to save battery and server resources: container log live-refresh and the system log auto-refresh keep their 5s base interval while new lines arrive, and double the interval up to a 30s cap when nothing changes (failed requests also back off); the cadence resets to the base interval as soon as new content appears. Short-lived operation polls (compose stack actions, docker image updates) are unchanged at 2s. The system log page's raw setInterval polling was folded into the shared poll-loop infrastructure

## [1.3.10] - 2026-10-17

### Changed

- All log views now show the newest line on top (Web and native iOS): container logs, compose stack operation logs, and docker image update logs. Live container log refreshes prepend new lines at the top instead of appending at the bottom, so reading older lines is no longer disturbed by incoming output. The same cursor-based incremental polling and boundary de-duplication are kept, with the merge direction mirrored

### Fixed

- Viewing logs of a container that was deleted or rebuilt (a ghost row restored from the local snapshot cache) showed the raw server error "No such container"; it is now mapped to a readable message. The list refresh self-heals such rows on the Web

## [1.3.9] - 2026-10-17

### Fixed

- Container and VM stop/restart actions no longer report false timeouts: these are blocking mutations on the unraid-api side (measured at ~11s while the server polls for the target state), so the 10s default request timeout fired before the action finished — the Web UI showed a failure even though the container had actually stopped or restarted. Action mutations now use a dedicated 60s timeout (`ACTION_TIMEOUT` in `graphql.ts`, applied to docker stop/restart and VM stop/reboot)

## [1.3.8] - 2026-10-17

### Added

- Dashboard card redesign: the per-core CPU bars are replaced by a spec line (model + N cores + max/current frequency, falling back to the current frequency when the max is unavailable, with de-bouncing for flaky upstream values); the memory card drops its expander and always shows a spec line (normalized vendor + capacity + DDR type + speed, empty slots filtered, lowest speed wins on mixed kits) plus a persistent used/available/cached row; queries that fail on unknown fields now strip those fields and retry automatically (compatible with older unraid-api versions, replacing static fallback queries)
- Shares overhaul: folders and disks split into separate tabs; the disks tab merges three data layers (parity/data disks with temperature and spin state, cache pools and the boot drive fetched via a dedicated POOLS_QUERY — verified not to wake spun-down array disks); disks and pools can be opened for read-only directory browsing (new read-only /mnt mount + nginx autoindex, ranged/resumable downloads, write operations/upload/edit/share links hidden outside the user root); fixes the 404 when tapping diskN pseudo-shares
- Native iOS app: cold-start snapshot cache (per-server stale-while-revalidate, cached data renders instantly on launch while refreshing in the background, wired into six pages) and a capsule search entry at the top of the Dashboard (aligned with the Containers page search drawer)
- Web and iOS both show only the primary NIC in the network section (br0/eth/bond priority) with matching sampling scope

### Changed

- Container compose: new `/mnt:/mnt:ro` read-only mount (for the disks tab; read-only mounts do not propagate new sub-mounts — recreate the container after adding disks/pools), and the host log mount moved from `/mnt/hostlog` to `/hostlog` (docker cannot create sub-mount points under a read-only parent). **Recreate the container after upgrading**; compose-api is unchanged, no need to re-run the install script

## [1.3.7] - 2026-10-10

### Added

- iOS look-and-feel overhaul: frosted-glass top bar and tab bar (translucent with backdrop blur), iOS Large Title collapsible navigation (34pt page title shrinks on scroll while the nav bar title cross-fades in), container/VM/file lists rebuilt as iOS rounded grouped lists with hairline separators, all cards unified to a flat grouped style, light background switched to the iOS grouped gray #F2F2F7
- Spring animations: bottom sheets and centered modals now animate with physics-based springs (offline-sampled WAAPI keyframes, zero dependencies, automatic fallback to the original CSS animations under prefers-reduced-motion)
- Haptic feedback on the iOS native shell: button taps, manual refresh completion, destructive-action confirmations (@capacitor/haptics; no-op on Web/PWA, requires TestFlight 1.3.7 or later)

## [1.3.6] - 2026-10-09

### Added

- Container update progress visualization: updating a container now shows live image-pull layer progress and rebuild logs (new async job API in compose-api, frontend log modal polls every 2s; conflicts return 409 and missing user templates return 422 instead of failing silently)

### Fixed

- All write operations (container updates and other PUT requests) failed on the iOS native shell with "compose-api unreachable": the nginx CORS Allow-Methods list omitted PUT, so cross-origin preflights were rejected — the list is now complete (GETs worked the whole time, which made this highly misleading)
- Updating large images reported failure in the UI while the server actually succeeded: the /graphql proxy's 60s timeout cut off long synchronous requests — proxy and frontend timeouts are now aligned at 300s

### Internal

- Frontend architecture refactor (no behavior change, groundwork for future iterations): zustand unifies global state (8 hand-rolled pub/sub implementations consolidated), TanStack Query takes over data caching/request dedup/invalidation (the hand-written localStorage cache layer is removed entirely), polling logic converged into a single hook, the oversized Settings/Debug/GlobalSearch pages split up, and a unified modal/button component system

**compose-api updated** (api.php gains dockerupdate/dockerlog endpoints; update-status.php gains single-image mode): re-run the install script on the host to upgrade the backend

## [1.3.5] - 2026-10-03

### Fixed

- Native-shell startup health check failed with "Load failed" on the graphql probe: upstream unraid-api is CORS-aware (reflects Origin + Allow-Credentials) and its headers stacked with nginx's add_header into duplicate Access-Control-Allow-Origin values, which are invalid per spec — upstream CORS headers are now stripped at the proxy so nginx is the single source (server logs showed 200s the whole time, making this look exactly like a firewall block)
- All /config/ reads and writes silently failed on the native shell (device counting, activation trail, settings.json write-back): auth_basic inside limit_except ran ahead of the OPTIONS short-circuit and rejected cross-origin preflights with 403 — replaced with a map-driven variable realm (GET/OPTIONS exempt, everything else still requires DAV credentials)
- Shares page showed "未获取到共享列表" on the native shell: useShares stripped the port from baseUrl (a same-origin-era leftover), so the webview resolved the endpoint as a relative path against capacitor://localhost — the native branch now uses apiBase()
- apiBase() now falls back to the legacy config key when the multi-server list is empty (fresh installs could not save/back up the WebDAV password — session 144)

### Added

- License issuance registry: gen-license auto-appends every signed key to .license-registry.jsonl (gitignored, full key string kept locally)
- License activation trail: the app records /config/license-activations.json on activation (which key on which device — email + key tail + deviceId + first/last seen, best-effort)

## [1.3.4] - 2026-10-03

### Fixed

- iOS native shell (TestFlight) could not reach LAN servers: Info.plist now declares NSLocalNetworkUsageDescription — without it iOS silently blocks local-network requests
- Cross-origin failures everywhere from the native shell (capacitor://localhost origin): nginx gains an explicit /healthz endpoint; OPTIONS preflight 204s now carry full Allow-Methods/Headers (add_header inside an if block does not inherit the outer ones); /dav/ preflight allows Range/If-Range (resumable downloads) and exposes ETag/Content-Range; auth-failure 403 responses now carry ACAO; the /files OPTIONS short-circuit moved ahead of rewrite...break (otherwise skipped, falling through to a 403 auth challenge)
- iOS native Save button failure: WKWebView's Web Share API has incomplete file support — downloads now write chunk-by-chunk to the Cache directory via the Capacitor Filesystem plugin and open the system share sheet via the Share plugin (chunked base64 avoids converting the whole file into one giant string)

Frontend-only release; compose-api is identical to v1.3.0–v1.3.3

## [1.3.3] - 2026-10-03

### Added

- Save button on the download bar once a download completes on iOS: opens the system share sheet with "Save to Files" to pick any location; cancelling keeps the data for another try

### Fixed

- Silent download loss on iOS: iPhone/iPad browsers and PWAs have no web download manager, so completed downloads previously vanished; since the share sheet requires a user gesture per platform rules, the flow is now "download → tap Save"
- Deploy script: IFS newline + eval could join multiple arguments into separate commands, running ssh as a bare interactive shell that hijacked piped stdin (observed executing a confirmation "yes" as a remote command); ssh now always uses -n and retry no longer uses eval

Frontend-only release; compose-api is identical to v1.3.0–v1.3.2

## [1.3.2] - 2026-09-30

### Added

- Settings → About now shows build introspection: the running bundle hash vs. the server's latest ("check for update" with one-tap reload when they differ — a stale-shell PWA can now self-diagnose and self-heal), plus per-page seed status lines for cold-start diagnostics

### Fixed

- Containers/VM tab slow again on cold start: the mount seed source (GraphQL namespace cache) gets deleted by design on mutations, stale poll ticks, and server switches — seeding then fell through to the multi-second live query. The seed now lives in a dedicated storage that is only overwritten by successful refreshes, never invalidated, and is scoped per server URL
- Shares root list slow on cold start for the same reason — same dedicated-seed fix (stale-while-revalidate; disk-wake semantics unchanged, no extra requests)

Frontend-only release; compose-api is identical to v1.3.0/v1.3.1

## [1.3.1] - 2026-09-28

### Added

- File download progress bar: live received/total/percentage with a cancel button; failed or cancelled downloads support resuming from the breakpoint (HTTP Range + If-Range validation — if the file changed in between, it automatically restarts from scratch instead of producing a corrupt file)

### Fixed

- Shares large-file downloads stalling mid-way: the hard 120s timeout is replaced by a 30s stall watchdog (no total time limit) with resumable downloads (Range / If-Range), so big files survive flaky connections
- Containers/VM tab took seconds to open: the page now seeds from the GraphQL cache on mount (stale-while-revalidate) and refreshes silently in the background

Frontend-only release; compose-api is identical to v1.3.0

## [1.3.0] - 2026-09-26

### Added

- Full server backup: export/restore `app-backup.json` (all settings and credentials) in one click — after reinstalling the PWA or switching devices, restore everything with just the WebDAV password
- Network IO card gains receive/transmit rate trend charts and text summaries (primary-interface scope, consistent with the big numbers)

### Changed

- Dashboard trend display rework: CPU / memory / network now show a compact text summary by default ("last N min sampled · avg / peak / low"), with the trend chart collapsed behind a toggle; the expanded chart is upgraded to a detailed mode — auto-scaled axis (snapped to multiples of 5, clamped to 0-100 for percentages), gridlines, time ruler, press-and-drag / hover to inspect any point, and Bézier-smoothed curves
- Destructive compose operations now confirm through a single entry point (the confirmation bar is the only execution path)
- Settings sections reordered: high-frequency items first
- Full-disk file index: the toggle now only controls the daily auto build and defaults to off on install (manual rebuild remains available anytime) — **compose-api updated; re-run the install script on the host to upgrade the backend**
- Deployment script cleanup: removed the broken `deploy-dev.sh` and `deploy-stable.sh --mode dev` image flows (compose runs a different tag, so they never took effect); `build.sh` no longer builds the image/tar that nothing consumed

### Fixed

- Disk temperature history row: no longer shows a meaningless "42–42°C" range when the temperature is flat — a single value is shown instead
- Stale badges ("·3h ago") no longer wrap onto two lines on narrow screens
- `deploy-stable.sh --dry-run` actually performed a real deployment — it now only prints

## [1.2.9] - 2026-09-19

### Added

- Webhook notifications go far beyond container events: new Feishu (Lark) group-bot provider with optional HMAC-SHA256 sign secret, plus 11 new event sources with per-source toggles in Settings — VM stop, UPS power/battery-low, parity check start/finish, disk status, disk temperature, array start/stop, unRAID native alert forwarding (same source as the webGui bell, incl. SMART), log keywords, CPU usage, memory usage and CPU temperature. Threshold-based events come with editable thresholds, hysteresis and cooldown; message templates gain a `{{category}}` variable

### Changed

- Native unRAID alert forwarding now dedupes by alert title: repeats of the same title (disk-temperature flapping, daily Fix Common Problems scans, …) are suppressed inside a 6-hour window (adjustable in Settings) instead of notifying every occurrence

### Fixed

- iOS home-screen PWA: the top bar (logo / bell / badges) rendered blurry while Safari was sharp. Root cause: `apple-mobile-web-app-status-bar-style=black-translucent` extends the PWA webview under the iOS status bar, where iOS applies a system-level blur — and iOS snapshots this setting into the home-screen icon, so no app update alone could fix it. The meta is now `black`. **Existing users must delete the home-screen icon and re-add it from Safari (Share → Add to Home Screen) to pick up the fix**

## [1.2.8] - 2026-09-19

### Changed

- Global search is now mobile-first: the file-search action sits directly under the input (was at the very bottom of the results), the input uses `enterKeyHint="search"` so phone keyboards show a "Search" key, and pressing Enter with a query (without arrow-key selection) runs the file search straight away — Pro searches the index, free tier enters the spin-up confirmation. Arrow-down then Enter still opens the highlighted result
- The real-time full-disk search links now spell out what happens ("nothing found? search all disks (wakes sleeping drives, ~1-2 min)")

### Fixed

- Tapping the search button on mobile now pops the keyboard immediately — the input is focused synchronously inside the tap gesture (was focused in a rAF callback, which mobile browsers block, requiring a second tap)
- PC keyboard hints no longer show on mobile: global search / command palette footers and the text editor's "Ctrl+S · Esc" status line are desktop-only now; command palette placeholder no longer shows "Ctrl+Shift+P" on phones

## [1.2.7] - 2026-09-19

### Added

- Full-disk file index (Pro): the host builds a filename index of `/mnt/user` once a day (cron, default 03:00) into the cache pool; searching files in global search reads the index — millisecond results with zero disk spin-up. New "Full-disk file index" card in Settings: on/off toggle, daily build hour picker (on the hour, 0-23), index stats (entries / size / built-at) and a manual rebuild button. Requires updating compose-api on the host (install script ships `update-file-index.sh` + `register-index-cron.sh`; old backends show an upgrade hint)

### Changed

- Global search file search is now a single entry: Pro users search the index directly (no spin-up); free users keep the v1.2.6 real-time full-disk search (with the spin-up confirmation) and see an unlock hint. The "cache pool only" search tier is removed from the UI (backend `scope=cache` kept for v1.2.6 compatibility)
- Full-disk file index is a Pro feature (Settings card and index search are gated)

### Fixed

- Cache-only shares that appear as symlinks under `/mnt/user` (e.g. `strm`, `appdata`, `isos`) were silently skipped by both the index build and the real-time full-disk search — `find` does not follow symlinks by default. Both now follow top-level share symlinks explicitly (index grew from 1.35M to 1.59M entries on the reference server)

## [1.2.6] - 2026-09-18

### Added

- Full-disk file search: a new "search everywhere" action in global search (below the cache-pool action) scans `/mnt/user` (the FUSE union of cache + all array disks) via compose-api `?action=search&scope=all`. It runs only after an explicit in-place confirmation warning that sleeping disks will be spun up (may take 1-2 minutes); the confirmation resets whenever the keyword changes, there is no "remember my choice", and the backend writes an audit log line for every full search. Requires updating compose-api on the host (old backends show an upgrade hint)
- Cache-pool search with zero hits now points to the full-disk search action

## [1.2.5] - 2026-09-18

### Added

- Global search (Cmd+K) now covers VMs, root shares and Compose stacks (read from existing caches only — never triggers new requests), with grouped results, recent-search history, and fuzzy matching with English/pinyin aliases (e.g. `docker` finds 容器/VM, `rz` finds 日志)
- Cache-pool file search: an explicit "search files on cache pool" action in global search calls the new compose-api `?action=search` endpoint (host-side `find` over `/mnt/cache` only — array disks are never touched and sleeping disks are never woken). Results deep-link into the Shares page. Requires updating compose-api on the host (install script updated; old backends show an upgrade hint)
- Containers page: in-page search box filtering Docker containers (name/image/state), VMs and Compose stacks with one input
- iOS app shell via Capacitor 8 (`ios/` in-repo; native mode prefixes all API paths with the active server URL, web behavior unchanged). Simulator smoke passed; device signing is a manual user step

## [1.2.4] - 2026-08-23

### Fixed

- Update badges for Docker containers and Compose stacks: new compose-api `?action=updates` endpoint is now the authoritative update source, working around three upstream unraid-api issues (daily digest cron disabled upstream, GraphQL not normalizing the `library/` prefix for official images, cached local digest frozen after out-of-band pulls) — badges for official images (e.g. ms-go) now show, and clear right after pull/rebuild
- Fix false-positive update badges caused by multi-RepoDigest rows in `docker images --digests` (now per-ref `docker image inspect`)
- Fix stacks with large command logs (e.g. Teslamate, >64 KB) failing with "HTTP 200" when opening details or pulling images: byte-truncated log tails could split multi-byte UTF-8 characters, breaking JSON encoding and returning an empty body
- Fix the stack detail modal log section collapsing while pull/rebuild is running

## [1.2.3] - 2026-08-21

### Security

- File access endpoints `/files` and `/dav/` now send `Content-Security-Policy: sandbox`: HTML/SVG files uploaded via WebDAV can no longer execute scripts in the app's origin when opened, so they cannot read the API key stored in `localStorage` (which grants full GraphQL and compose-api access). Image/text/download previews are unaffected
- Added `X-Content-Type-Options: nosniff` to the `/files`, `/dav/`, and `/var/log/` locations (they define their own `add_header` directives, which previously dropped the server-level `nosniff` inheritance)

## [1.2.2] - 2026-08-14

### Changed

- Dashboard card sorting: the move up/down buttons are folded into a popup menu on the drag handle. Only the handle is visible by default (100px → 36px), so it no longer overlaps card titles; keyboard arrows and 32px touch targets are preserved
- Dashboard drag preview: while dragging a card, the cursor-following image is now a full-size translucent clone of the card (rounded corners + shadow) instead of the browser's default translucent "white box" snapshot of the tiny handle

### Fixed

- Sort controls no longer leave a translucent background stuck after tapping on iOS (sticky `:hover`); hover backgrounds were removed in favor of active-state feedback + keyboard focus ring
- Alert popup "Open in WebUI" opened a blank page in iOS PWA (JS `window.open` is unreliable in PWAs, and deep links require a webGui session) — all WebUI entries now point to `{serverUrl}/login` via a real `<a target="_blank">` link
- README: screenshot placeholders replaced with actual app screenshots

## [1.2.1] - 2026-08-10

### Fixed

- Shares file manager: `#` filenames were truncated by URL fragment parsing; Chinese rename/move/copy failed (MOVE/COPY `Destination` header threw on non-ASCII) — DAV paths are now encoded uniformly at every exit point
- Shares root manual refresh was a no-op within the 30-minute cache window (cache namespace is now invalidated first)
- Shares large-file download/preview was killed by the 15s default DAV timeout (raised to 120s for full-file reads)
- Shares share links were double-encoded, causing 404 for Chinese paths
- Safari could produce NaN dates in file listings (autoindex date parsing no longer relies on `Date.parse` locale behavior)
- Settings: server URLs with spaces after the protocol, missing protocol, or invalid format were saved as-is and broke the app — all save paths now normalize and validate the URL
- Settings "About" version was hardcoded and stale; it is now injected at build time from `package.json`
- `release.sh` now syncs the `package.json` version field during releases

### Known limitations

- Multi-server switching only swaps the API key; data requests still go through this container's same-origin proxy (the unRAID host running the container). Single-server usage is unaffected.

## [1.2.0] - 2026-08-09

### Added

- Enhanced VM details (CPU/memory/disks/network/passthrough/snapshots, read from libvirt XML)
- Local alert list in the Dashboard alert bell (unRAID notifications viewable in-app)

### Fixed

- PWA caching overhaul: build-hash-versioned service worker, no-cache headers, auto-reload on update — iOS PWAs no longer stick on old bundles
- Dashboard fixes: manual refresh cache invalidation, trend chart labels, weighted array usage, favorites touch targets, retry button on error banner
- Container tab fixes: refresh button disabled state, unified cache invalidation, VM deep-link highlight
