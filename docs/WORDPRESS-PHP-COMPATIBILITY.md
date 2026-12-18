# Indie Empire 1.3.3.2 — compatibility review

Baseline: accepted 1.3.3.1. Minimums unchanged: WordPress 6.5, PHP 8.1. Added six read-only diagnostic rows (minimums, three debug flags, runtime status). Debug log paths are never exported. Debug flags describe configuration, not effective server error display. Unsupported runtime guard now precedes integrity boot; missing-file fallback on supported runtimes is unchanged. No data migration or new dependency.

## Static review and limits
Targeted source search for removed/deprecated functions (each, create_function, utf8_encode/decode, strftime/gmstrftime, money_format, get_page_by_title, wp_get_sites, mysqli_ping, split/ereg) found no matching calls. This is not an exhaustive API or type-flow audit. Existing OpenSSL availability guards and optional ZipArchive/Fileinfo detection reviewed; no change to encryption or ticketing. PHP 8.4 CLI lint with E_ALL is syntax-only. No WordPress runtime or PHPCompatibility/PHPCS runner available. Existing Tested up to header retained from baseline, not independently verified.

## Compatibility matrix
| Target | Evidence | Status |
|---|---|---|
| PHP 8.1, 8.2, 8.3, 8.5 | No interpreter available | Pending |
| PHP 8.4.24 | CLI lint only | Runtime pending |
| WordPress 6.5–6.9 and released 7.x | No local WP runtime | Pending |

For each supported WP/PHP combination, use an isolated install with WP_DEBUG enabled and display disabled; test fresh activation, upgrade, all enabled modules, optional dependency removal, ticketing, export/import and inspect logs for notices/deprecations. Record exact versions and failures. Do not test unsupported combinations as supported.

## Release gates
71 retained scanner exceptions require individual security validation; jsQR exact provenance and redistribution licensing unresolved; fresh-install external consent and comprehensive source security audit pending. No claim of full compatibility or clean Plugin Check on this build.

## Regression checklist
- Update and verify version and all manifest hashes; existing records and module settings intact.
- Verify six new diagnostic rows, debug flag changes and JSON export; no debug log path or secrets.
- Verify unauthorized, GET and invalid nonce exports rejected.
- On isolated unsupported PHP/WP environment verify startup guard and activation rejection; supported missing-file fallback works.
- Test optional extensions unavailable, encrypted credentials, mail, YouTube, ticket issue/PDF/check-in/reversal, reports, migration, privacy, player, EPK, Elementor and public event styling.
- Run all five Plugin Check categories with errors and warnings enabled; inspect debug logs.
