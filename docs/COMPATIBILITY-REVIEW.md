# Indie Empire 1.3.3.1 — Compatibility Center

> Historical development snapshot. Statements below describe that build; for current provenance, maintainer and release status, see [RELEASE-VERIFICATION.md](RELEASE-VERIFICATION.md). Earlier limitations and review gaps are not automatically resolved.
Baseline: accepted 1.3.2.8. New class includes/class-compatibility.php is loaded only with Tools; startup preflight includes the file. Tools page links to the new section. No database changes or external probes. Diagnostics are computed on demand, not stored. Export uses authenticated admin-post, manage_options, Tools enabled, POST and nonce, private no-store headers and WordPress JSON encoding. Only enumerated environment values and module selections are exported; no credentials, URLs, paths, user records, ticket data or full configuration dump. Version and configuration details still merit private handling.

Detection includes WordPress/PHP minimums, database version, HTTPS, REST API presence (not reachability), cron spawning configuration (not execution), memory/execution/upload limits, encryption availability, ZipArchive, Fileinfo, Elementor, WooCommerce, HPOS, external object cache, multisite and theme type. Module status reflects selection and known paid-ticket dependency, not runtime readiness. No browser, database engine, web server or hosting certification. Existing module implementation classification is conservative. No new suppressions. No public CSS or ticket/credential code changes.

## Outstanding gates
Exact jsQR upstream provenance and redistribution rights; individual review of 71 existing PHPCS directives; fresh-install external service consent; comprehensive security review. Compatibility matrix and live WordPress Plugin Check remain unverified. Prior HPOS tests were user-reported on their staging environment, not universal certification.

## Regression checklist
- Update, version, integrity, no startup errors, data preserved.
- Tools link, diagnostics table, keyboard and mobile layout, health and backup controls unchanged.
- Compare WordPress/PHP/database/HTTPS/limits with Site Health; verify cron and REST labels do not imply reachability.
- Test optional dependencies enabled/disabled, HPOS on/off, missing ZIP/Fileinfo/OpenSSL on isolated staging; module selection and planned labels.
- Export valid JSON; no secrets, paths, URLs, records; POST/nonce/capability rejection; disabled Tools blocks export.
- Artist/EPK/player/events/Elementor, ticket issue/PDF/check-in, SMTP/YouTube, migration/privacy regression.
- Run all five Plugin Check categories with no exclusions; report actual findings.
