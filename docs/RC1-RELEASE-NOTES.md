# Indie Empire 1.4.0 RC1 — December 16, 2026

> Historical development snapshot. Statements below describe that build; for current provenance, maintainer and release status, see [RELEASE-VERIFICATION.md](RELEASE-VERIFICATION.md). Earlier limitations and review gaps are not automatically resolved.

Feature freeze from Beta.13.2. This is a release candidate, not a production certification. No functional code changes or schema changes are introduced by this packaging step.

## Included
- Artist profile redesign and compact circular playback buttons.
- Web EPK builder, PDF EPK and combined formats; publication-aware profile links and EPK routes.
- Artist slug permalinks and legacy ID URL redirects; plain permalink fallback.
- Existing public persistent playback and navigation, roster, music, events and integrations.

## Validation status
Project owner reported 45 passed checks and one N/A on the earlier Beta.12 baseline, including public desktop and mobile playback (iPhone and Android), administration and WooCommerce functional checks. Later visual and permalink updates received positive owner feedback, but complete itemized regression results were not supplied.

## Known limitations and remaining gates
- Authenticated continuous playback/navigation may fall back to full page loads.
- WooCommerce shop-page player compatibility was not tested.
- Direct Media Library PDF URLs may remain accessible after unpublishing an EPK.
- Previous custom slug URLs are not automatically redirected after a slug change.
- Fresh installation, version-to-version upgrade, final RC1 smoke test, full EPK format and permalink regression, broader compatibility and comprehensive security review remain outstanding. Third-party bundle provenance remains unverified.

## Installation
Back up database and uploads. Install over Beta.13.2 on staging, save WordPress permalink settings and clear caches. Keep Beta.13.2 and a compatible backup for rollback. Test logged-out navigation and playback, EPK publication and PDF modes, and admin editing before production deployment.
