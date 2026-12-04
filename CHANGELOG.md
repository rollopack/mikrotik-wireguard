# Changelog

All notable changes to this project will be documented in this file.

## [2.7.0] - 2026-12-04
- **Security**: new peers receive a mandatory server-generated preshared key; intentional regeneration replaces the key and invalidates the previous client configuration.
- **Added**: client `.conf`, `.rsc` and QR exports include the PSK; the peer list shows an accessible shield indicator without exposing its value.

## [2.6.2] - 2026-11-10
- **Performance**: renaming, enabling, disabling and deleting a peer update the row already on screen instead of refetching the whole peer list; an in-flight refresh can no longer overwrite the change.
- **Performance**: the API releases the PHP session lock before contacting RouterOS, so concurrent dashboard requests no longer wait for each other.
- **Performance**: REST peer queries no longer transfer the public key, which the dashboard never displays.
- **Fixed**: renaming a peer shows a saving indicator with a disabled button until the router confirms; on failure the dialog stays open and the form can be submitted again.
- **Changed**: idle sessions now expire after 60 minutes of inactivity.
- **Tests**: regression coverage for local peer updates, stale refresh handling, session-lock ordering, peer projection and rename feedback.

## [2.6.1] - 2026-10-27
- **Performance**: dashboard delivery no longer waits for RouterOS; peers and interface status load asynchronously in one dashboard response.
- **Performance**: modal markup and QR generation load on demand; REST peer requests project only required fields and static assets are compressed and cached.
- **Changed**: Outfit fonts are self-hosted, and asset URLs change when deployed static files change.
- **Fixed**: peer activation and confirmed deactivation show progress immediately; cancelling peer creation no longer reloads the peer list.

## [2.6.0] - 2026-10-16
- **Added**: header badge now shows the WireGuard listen port, but only when it differs from the port in the configured endpoint.
- **Added**: "?" button in the header opening an About popup with the app version and the README, rendered locally by a dependency-free Markdown renderer that starts at the Configuration section.
- **Fixed**: generated `.rsc` client scripts use the interface name from the server config.
- **Fixed**: native-mode peer lists are normalized so IP allocation and collision detection operate on a consistent array.
- **Fixed**: the Python bridge is force-killed on timeout even when `ext-pcntl` is unavailable.
- **Fixed**: dashboard pagination no longer goes out of range while a client-side filter is active.
- **Fixed**: the configuration error hint now points to the actual config files instead of a stale example name.
- **Fixed**: on narrow screens the header badge wraps instead of pushing the logout button off screen.
- **Changed**: the dashboard reuses the peers fetched during the connection test, removing a duplicate request on first load.
- **Changed**: the About popup uses a more readable link colour and wider spacing between sections.
- **Security**: `.admin-hash` and `.api-token` are written with owner-only permissions (`0600`); new `saveApiToken()` helper.
- **Security**: `setup.php` now sends a Content-Security-Policy and `login.php` no longer allows inline scripts.
- **Security**: `api.php` rejects an unknown `?server=` parameter with HTTP `400` instead of silently falling back to the default config.
- **Docs**: fixed the configuration table and secret-permission guidance in `README.md`, refreshed `API.md`, and updated `AGENTS.md`.

## [2.5.1] - 2026-09-23
- **Fixed**: Helm deployment restores the root `config.php` loader via a ConfigMap `subPath` mount, fixing HTTP 500 errors on clean container deployments while keeping per-router configs under `configs/`.
- **Docs**: unified the Docker guides into a single `build/README.md` (image, Compose, registry) and removed `build/README-DOCKER.md`; added Deployment sections to `README.md` and `AGENTS.md`; fixed the plain `docker run` example to provide the required configuration files.
- **Contributor**: Jorg Mertin (`@HaleyACS`) contributed the Helm loader fix.

## [2.5.0] - 2026-09-16
- **Added**: QR Code tab in the peer creation and client export modals for scanning WireGuard configurations with mobile apps.
- **Added**: Local QR generation from the complete `.conf` content, with responsive layout and accessibility labels.
- **Added**: English and Italian translations for the QR Code interface.
- **Security**: QR data is generated in the browser, cleared when modals close, and never sent to a third-party service.
- **Tests**: Added dashboard QR asset and modal integration coverage.

## [2.4.0] - 2026-09-14
- **Added**: Docker image and Docker Compose deployment support with persistent authentication/session storage.
- **Added**: Helm chart for Kubernetes deployment with multiple RouterOS servers, Kubernetes Secrets, persistence, Ingress and TLS configuration.
- **Added**: `client_dns` support for generated WireGuard `.conf` and MikroTik `.rsc` client configurations.
- **Added**: Conditional RouterOS client export metadata (`client-address`, `client-endpoint`, `client-dns`) for QR/client configuration generation. Enabled by default and requires RouterOS 7.21+ on the server CHR; set `client_export_metadata` to `false` for older RouterOS versions.
- **Fixed**: RouterOS client endpoint metadata no longer duplicates the WireGuard port in generated client configurations.
- **Security**: Docker and Compose deployment files exclude `build/.env` from Git and image build contexts.
- **Tests**: Added coverage for DNS exports, RouterOS client metadata, legacy metadata opt-out, IPv6 endpoints and configuration validation.
- **Contributor**: Jorg Mertin (`@HaleyACS`) contributed the Docker, Compose, Helm, DNS and RouterOS client export changes.

## [2.3.0] - 2026-08-18
- **Added**: Public API endpoint `src/public-api.php` for machine-to-machine integration — creates a WireGuard peer via `POST ?action=create_peer` and returns IP, key pair, `.conf` and `.rsc`
- **Added**: `check_peer` (GET) + `regenerate_peer` (POST) actions — name-existence check and key regeneration for an existing peer (same name/IP, new key pair) to support the "name already exists → ask to overwrite" flow
- **Added**: `delete_peer` (POST) and `toggle_peer` (POST, `{name, disabled}`) actions — client removal and reversible suspension (enable/disable without touching keys)
- **Added**: `WireGuardManager::findPeerByName()`, `regeneratePeer()`, `deletePeerByName()`, `togglePeerByName()` (case-insensitive lookup, same response shape as `addPeer()`)
- **Security**: unknown `server` query param now returns HTTP `400` instead of silently falling back to the default config (`ConfigManager::serverExists()`)
- **Added**: Bearer token authentication (`.api-token`, gitignored) with `getApiToken()`/`isApiTokenValid()`/`requireApiToken()` in `src/auth.php`
- **Security**: `.htaccess.example` now includes a `<FilesMatch "^\.">` block to prevent direct download of `.api-token`/`.admin-hash`
- **Docs**: "Public API" section in `README.md` (setup, actions table, request/response contract, curl examples for the create/overwrite flow)
- **Tests**: `PublicApiAuthTest` (token loading/validation) + `findPeerByName`/`regeneratePeer`/`deletePeerByName`/`togglePeerByName`/`serverExists` coverage (134 → 157 tests)

## [2.2.2] - 2026-07-31
- **Security**: CSP `script-src` now uses a per-request nonce — `'unsafe-inline'` removed; `AppConfig` inline block is nonce-tagged
- **Changed**: all inline JS handlers removed — interactivity via `data-action` + event delegation
- **Added**: DNAT Port column is now sortable; `dnatPort(ip)` helper deduplicates the port formula
- **Added**: contextual empty states (no peers / no search results) with new i18n keys (EN/IT)
- **Accessibility**: `role="dialog"`/`aria-modal`/`aria-labelledby` on all modals, `role="alert"` banner, `role="status"` toast, closed modals out of tab order, global `:focus-visible`, `prefers-reduced-motion`, `aria-label` on copy/icon buttons
- **Refactor**: generic `openModal`/`closeModal` helpers (focus trap + restore, Escape handling); removed `cloneNode` hack in confirm/delete modals
- **Cleanup**: removed dead connection-test if/else and 10 unused i18n keys; dropped `.table-wrapper` wrapper and footer CSS

## [2.2.1] - 2026-07-30
- **Fixed**: setup.php CSRF validation — token now persisted in session (no more "invalid token" error)
- **Fixed**: bare `$this->config[...]` accesses now use safe `??` fallbacks
- **Added**: duplicate peer name detection with translated error messages (EN/IT)
- **Added**: `normalizeBool()` helper to deduplicate boolean normalization across clients
- **Changed**: `addPeer()` split into focused private methods (`resolvePeerId`, `handleCollision`)
- **Changed**: better HTTP error parsing in REST client (supports `error` key)
- **Changed**: toast duration increased from 3s to 5s
- **Changed**: test runner skips abstract classes; auth test base renamed to `AuthTestCaseBase.php`

## [2.2.0] - 2026-07-28
- Configurable DNAT and Traffic columns
- Compact traffic layout

## [2.1.0] - 2026-07-23
- `export_mode` config option (`conf`/`rsc`)
- Auto-copy config on peer creation/regeneration
- Tab normalization

## [2.0.0] - 2026-07-23
- Multi-server support: `ConfigManager`, `configs/` directory, server selector dropdown

## [1.9.0] - 2026-07-15
- Security fixes: XSS, CSP, CSRF
- IP collision retry
- Pagination
- Interface status panel
- Handshake timeout
- GPL-3.0 headers + LICENSE file
- Updated screenshots

## [1.8.6] - 2026-07-14
- Click-to-copy peer name

## [1.8.5] - 2026-07-10
- "Hide offline" also hides disabled peers

## [1.8.4] - 2026-07-10
- Toggle peer enable/disable button

## [1.8.3] - 2026-07-06
- Accessibility fixes (aria, focus trap, semantic HTML)
- Custom confirm modal
- Removed inline styles
- Added missing translations

## [1.8.2] - 2026-07-06
- Brute-force protection
- Secure session cookie flags
- Collision detection in `addPeer`
- `extractUniqueIpv4Addresses` helper
- Dropped deprecated `setAccessible(true)`
- Auth functions no longer take `$config` param

## [1.8.1] - 2026-07-02
- Performance: removed redundant `getServerPublicKey` call
- Native mode compatibility via `getPppSecrets`
- Trimmed `formatHandshake` trailing space
- Dropped dead `MikrotikApiClient` mode param
- 47 new tests (client factory, api client, auth edges, i18n)

## [1.8.0] - 2026-07-02
- Native API mode fully decoupled from REST — all operations via Python bridge

## [1.7.0] - 2026-07-02
- Session expiry check
- Subnet from config
- `formatBytes` deduplication
- Configurable peer comment and management IP
- Configurable dashboard refresh interval
- Search filter persisted across page reloads
- IP collision fix when peers lose interface reference
- Login CSS moved to external file
- Expanded tests

## [1.6.1] - 2026-06-17
- Unified auth storage: `.admin-hash` only, removed config key
- Cleaned up `.gitignore`
- Updated Quick Start with setup flow

## [1.6.0] - 2026-06-17
- Logout icon
- CSRF protection
- Security headers

## [1.5.1] - 2026-06-17
- Authentication mandatory (no more auth-free access)

## [1.5.0] - 2026-06-17
- PHP session login with web setup

## [1.4.5] - 2026-06-17
- Fixed `.htaccess` syntax: removed `<RequireAll>`, direct `Require ip`

## [1.4.4] - 2026-06-17
- Moved `.htaccess` to `.gitignore`, added `.htaccess.example` template

## [1.4.3] - 2026-06-17
- Fixed translations, button state, empty state icon
- Added VPN IPs export button with SSTP/PPTP secret options
- Updated Dashboard screenshot

## [1.4.1] - 2026-06-16
- Bugfix release

## [1.4.0] - 2026-06-16
- Dual API mode (rest + native) with factory pattern

## [1.3.2] - 2026-06-15
- Removed test command from Quick Start (docs)

## [1.3.1] - 2026-06-15
- Removed remaining demo mode references
- Fixed GitHub URL in README, synced AGENTS.md

## [1.3.0] - 2026-06-15
- i18n support and major UI overhaul
- Configurable DNAT port formula, disclaimer, security warnings
- Config validation, consistent error handling, peer mutation tests
- README cleanup
