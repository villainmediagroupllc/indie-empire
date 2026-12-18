# Phase 18B.8 — scanner exception inventory and partial review

Baseline: 1.3.2.6.2. Candidate: 1.3.2.7.

71 ignore directives before and after; no blanket disable directives introduced. No suppression removed without proof of equivalence.

## Changes

- Mail retry now checks edit_shop_order for the requested order in addition to the existing POST, nonce and manage_options guard. Test HPOS and custom administrator roles.

- Attendance dashboard explicitly requires manage_options, in addition to its guarded settings caller.

## Inventory

The following is a complete directive inventory, with existing source rationale quoted. It is not an independent validation of each rationale. All retained pending full data-flow review. Baseline line numbers.
| File:line | Rules | Existing rationale | Disposition |
|---|---|---|---|
| includes/class-admin.php:43 | WordPress.Security.NonceVerification.Recommended | Read-only admin navigation selection. | Retained; full validation pending |
| includes/class-admin.php:64 | WordPress.Security.EscapeOutput | CSS selectors are assembled from fixed registered menu slugs; HTML escaping would alter CSS. | Retained; full validation pending |
| includes/class-checkin.php:13 | WordPress.Security.NonceVerification.Recommended | Read-only scanner routing or administrator attendance filters; mutations use separate nonce-protected handlers. | Retained; full validation pending |
| includes/class-checkin.php:16 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Code normalized and validated against exact hexadecimal format before lookup. | Retained; full validation pending |
| includes/class-checkin.php:19 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Acquire order advisory lock before redemption; cannot cache locks. | Retained; full validation pending |
| includes/class-checkin.php:21 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Atomic unique option insert prevents simultaneous duplicate admission; cannot cache writes. | Retained; full validation pending |
| includes/class-checkin.php:23 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Release order advisory lock on the same connection. | Retained; full validation pending |
| includes/class-checkin.php:29 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Read current admission state directly; bypass stale option caches. | Retained; full validation pending |
| includes/class-checkin.php:35 | WordPress.Security.NonceVerification.Recommended | Read-only scanner routing or administrator attendance filters; mutations use separate nonce-protected handlers. | Retained; full validation pending |
| includes/class-checkin.php:37 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Read latest reversal audit by option prefix; no native prefix enumeration API. | Retained; full validation pending |
| includes/class-checkin.php:40 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Acquire order advisory lock before reversal. | Retained; full validation pending |
| includes/class-checkin.php:42 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Read authoritative admission record under lock before reversal. | Retained; full validation pending |
| includes/class-checkin.php:44 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Release order advisory lock on the same connection. | Retained; full validation pending |
| includes/class-design.php:12 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Design settings validated by sanitize() with field-specific rules. | Retained; full validation pending |
| includes/class-design.php:15 | WordPress.Security.NonceVerification.Recommended | Read-only asset selection or status notice. | Retained; full validation pending |
| includes/class-design.php:17 | WordPress.Security.NonceVerification.Recommended | Read-only asset selection or status notice. | Retained; full validation pending |
| includes/class-event-backup.php:20 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Read current admission and reversal records by prefix; no native prefix enumeration API. | Retained; full validation pending |
| includes/class-event-backup.php:25 | WordPress.Security.EscapeOutput | JSON download is encoded with wp_json_encode; HTML escaping corrupts the snapshot. | Retained; full validation pending |
| includes/class-event-backup.php:29 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | PHP upload metadata is type checked and temporary path verified with is_uploaded_file and size limit. | Retained; full validation pending |
| includes/class-health.php:10 | WordPress.WP.AlternativeFunctions.file_system_operations_fopen, WordPress.WP.AlternativeFunctions.file_system_operations_fclose | Native stream handle required for locking or bounded streaming; WP_Filesystem has no equivalent handle API. Close native stream handle to release resources and locks. | Retained; full validation pending |
| includes/class-integration-widget.php:19 | WordPress.Security.EscapeOutput | Internal shortcode renderer returns HTML with contextual escaping; preserve widget controls and media. | Retained; full validation pending |
| includes/class-integration-widget.php:131 | WordPress.Security.EscapeOutput | Internal event widget renderer returns HTML with contextual escaping; preserve calendar and ticket controls. | Retained; full validation pending |
| includes/class-integrations.php:26 | WordPress.Security.NonceVerification.Recommended | Read-only admin asset selection. | Retained; full validation pending |
| includes/class-live-design.php:11 | WordPress.Security.NonceVerification.Recommended | Read-only admin asset selection. | Retained; full validation pending |
| includes/class-live-design.php:17 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | clean() validates each design field. | Retained; full validation pending |
| includes/class-live-design.php:22 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Live design settings validated by clean() with field-specific rules. | Retained; full validation pending |
| includes/class-live.php:20 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Event fields individually validated including dates, timezone, URLs and artist IDs. | Retained; full validation pending |
| includes/class-live.php:31 | WordPress.Security.NonceVerification.Recommended | Public read-only event routing with visibility validation. | Retained; full validation pending |
| includes/class-live.php:33 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Recommended | Exact route allowlist or decimal ID validation follows; invalid routes must remain invalid. Public read-only event routing with visibility validation. | Retained; full validation pending |
| includes/class-live.php:36 | WordPress.Security.EscapeOutput | Internal event renderers produce markup with contextual escaping; preserve ticket and media controls. | Retained; full validation pending |
| includes/class-mail.php:19 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Password must remain byte-exact; other fields validated by save/test callers. | Retained; full validation pending |
| includes/class-mail.php:28 | WordPress.Security.NonceVerification.Recommended | Read-only status notice. | Retained; full validation pending |
| includes/class-media.php:13 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Media fields individually validated including attachment MIME and kind. | Retained; full validation pending |
| includes/class-migration.php:8 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Server filesystem path is canonicalized with realpath, never used as a write destination. | Retained; full validation pending |
| includes/class-migration.php:19 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Exact title/type match includes disabled modules and must see imports earlier in this request. | Retained; full validation pending |
| includes/class-migration.php:22 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | PHP upload metadata is type checked and temporary path verified with is_uploaded_file; do not rewrite filesystem paths. | Retained; full validation pending |
| includes/class-migration.php:24 | WordPress.WP.AlternativeFunctions.file_system_operations_copy | Copy verified PHP upload into an existing private tempnam file; avoid public uploads. | Retained; full validation pending |
| includes/class-migration.php:25 | WordPress.Security.EscapeOutput | Preview form is constructed locally with escaped titles, URL, token and WordPress nonce markup. | Retained; full validation pending |
| includes/class-migration.php:26 | WordPress.WP.AlternativeFunctions.file_system_operations_fopen | Native stream handle required for locking or bounded streaming; WP_Filesystem has no equivalent handle API. | Retained; full validation pending |
| includes/class-migration.php:28 | WordPress.WP.AlternativeFunctions.file_system_operations_fopen, WordPress.WP.AlternativeFunctions.file_system_operations_fclose | Native stream handle required for locking or bounded streaming; WP_Filesystem has no equivalent handle API. Close native stream handle to release resources and locks. | Retained; full validation pending |
| includes/class-modules.php:38 | WordPress.Security.NonceVerification.Recommended | Read-only status notices. | Retained; full validation pending |
| includes/class-music.php:23 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Release and track fields individually validated including attachment types and artist IDs. | Retained; full validation pending |
| includes/class-press.php:11 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Press fields sanitized individually; attachment IDs validated. | Retained; full validation pending |
| includes/class-press.php:14 | WordPress.Security.NonceVerification.Recommended | Public read-only EPK routing with visibility validation. | Retained; full validation pending |
| includes/class-press.php:16 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Recommended | Exact route allowlist or decimal ID validation follows; invalid routes must remain invalid. Public read-only EPK routing with visibility validation. | Retained; full validation pending |
| includes/class-press.php:18 | WordPress.Security.EscapeOutput | Internal player and media renderers return contextually escaped markup; retain embeds and playback attributes. | Retained; full validation pending |
| includes/class-public.php:19 | WordPress.Security.NonceVerification.Recommended | Public read-only profile routing with visibility validation. | Retained; full validation pending |
| includes/class-public.php:21 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Recommended | Exact route allowlist or decimal ID validation follows; invalid routes must remain invalid. Public read-only profile routing with visibility validation. | Retained; full validation pending |
| includes/class-public.php:23 | WordPress.Security.EscapeOutput | Internal profile and directory renderers generate markup with contextual escaping; preserve player data and media markup. | Retained; full validation pending |
| includes/class-roster.php:41 | WordPress.DB.SlowDBQuery.slow_db_query_meta_query | Existing authoritative artist type filter; avoids loading unrelated artists and metadata. Benchmark before replacing with a derived index. | Retained; full validation pending |
| includes/class-roster.php:57 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | Roster fields individually validated by type, including URLs, IDs and attachment types. | Retained; full validation pending |
| includes/class-setup.php:39 | WordPress.Security.NonceVerification.Recommended | Read-only status notice. | Retained; full validation pending |
| includes/class-ticket-index.php:8 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Atomic database increment enforces per-user scan rate across concurrent requests. | Retained; full validation pending |
| includes/class-ticket-index.php:10 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Read authoritative rate counter without stale cache. | Retained; full validation pending |
| includes/class-ticket-index.php:12 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Delete expired rate counters by prefix and minute; no native prefix deletion API. | Retained; full validation pending |
| includes/class-ticket-issuance.php:22 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Acquire database advisory lock; must execute on every issuance. | Retained; full validation pending |
| includes/class-ticket-issuance.php:24 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Release database advisory lock; must execute on the same connection. | Retained; full validation pending |
| includes/class-ticket-issuance.php:34 | WordPress.Security.EscapeOutput | PDF bytes must remain unchanged; email preview is locally generated HTML with escaped dynamic fields. | Retained; full validation pending |
| includes/class-ticket-issuance.php:35 | WordPress.WP.AlternativeFunctions.file_system_operations_mkdir, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir | Atomic private directory creation with mode 0700; do not use public uploads or permissive directory defaults. Remove empty private temporary directory only. | Retained; full validation pending |
| includes/class-ticket-issuance.php:37 | WordPress.Security.NonceVerification.Recommended | Read-only customer PDF download authorized by stored order key, exact ticket token and paid admission validity; no session required. | Retained; full validation pending |
| includes/class-ticket-issuance.php:39 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Recommended | Order key compared byte-for-byte with stored WooCommerce key using hash_equals. Read-only customer PDF download authorized by stored order key, exact ticket token and paid admission validity; no session required. | Retained; full validation pending |
| includes/class-ticket-issuance.php:42 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Recommended | Token validated against exact hexadecimal format and compared using hash_equals. Read-only customer PDF download authorized by stored order key, exact ticket token and paid admission validity; no session required. | Retained; full validation pending |
| includes/class-ticket-issuance.php:44 | WordPress.Security.EscapeOutput | Authorized PDF download emits generated binary PDF bytes; HTML escaping corrupts the file. | Retained; full validation pending |
| includes/class-ticket-reports.php:7 | WordPress.Security.NonceVerification.Recommended | Read-only report filters; screen requires manage_options and export additionally verifies its nonce. | Retained; full validation pending |
| includes/class-ticket-reports.php:16 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber | Exactly 200 values are verified before passing the supported array argument. Bounded batch reads current admission records; persistent caching would stale attendance reports. | Retained; full validation pending |
| includes/class-ticket-reports.php:32 | WordPress.WP.AlternativeFunctions.file_system_operations_fopen, WordPress.WP.AlternativeFunctions.file_system_operations_fclose | Native stream handle required for locking or bounded streaming; WP_Filesystem has no equivalent handle API. Close native stream handle to release resources and locks. | Retained; full validation pending |
| includes/class-tools.php:17 | WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching | Export includes unregistered post types and private statuses; fresh raw fields preserve backup fidelity. | Retained; full validation pending |
| includes/class-tools.php:26 | WordPress.WP.AlternativeFunctions.file_system_operations_readfile | Stream private ZIP directly to response without allocating archive-sized memory. | Retained; full validation pending |
| includes/class-tools.php:28 | WordPress.Security.EscapeOutput | JSON download is encoded with wp_json_encode; HTML escaping corrupts the export. | Retained; full validation pending |
| includes/class-youtube.php:24 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | clean() validates each channel field. | Retained; full validation pending |
| includes/class-youtube.php:29 | WordPress.Security.ValidatedSanitizedInput.InputNotSanitized | clean() validates each channel field. | Retained; full validation pending |
## Outstanding
Review all generated HTML and nested field sanitizers end-to-end; test prepared SQL, locks, upload isolation, exact route matching, and guest PDF authorization. Existing broad EscapeOutput sniff-level exceptions remain. Verify jsQR provenance before public release. WordPress runtime and Plugin Check not available in this build environment.
## Regression
Install on staging; verify integrity; test authorized and unauthorized mail retry, attendance dashboard, ticket issuance/redemption/reversal, migration, reports, public routes, credential encryption, event buttons and all five Plugin Check categories.
