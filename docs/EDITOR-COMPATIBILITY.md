# Indie Empire 1.3.3.4 — Editor compatibility

Baseline: 1.3.3.3.1. Targeted source review, not runtime certification.

## Inventory
12 general integrations plus 8 Live integrations register dynamic blocks and shortcodes; Hero is Elementor-only. 21 Elementor widgets total (12 general + Hero + 8 Live), not 22 as previously reported. Roster and Player have special shortcode registration; Player requires its module. IDs, attributes, responsive controls and render callbacks unchanged.

## Changes
- Block editor-only CSS via enqueue_block_assets and screen guard; no frontend audio scripts added to admin. Static SSR preview marked noninteractive with inert and pointer-events; editor controls remain outside preview. Dynamic design variables are not reproduced by these static styles.
- Carousel WeakMap state retained on detached nodes, resize observer disconnected and reconnected; cloned markup clears stale pagination. Existing artwork playback dispatch unchanged. Same-root internal markup replacement is not handled by this change.
- Two read-only editor diagnostics; no versions, paths or secrets added to reports.
- Existing broad frontend asset loading retained deliberately: conditional loading could break persistent navigation and embedded templates.

## Scope and limitations
EDIT-01 registration inventory reviewed, not every control independently audited. EDIT-02/03 Free/Pro runtime pending. EDIT-04 Elementor preview pending. EDIT-05 responsive controls unchanged; runtime pending. EDIT-06 reinsertion improvement; duplication tests pending. EDIT-07/08 block registration and preview improved; runtime pending. EDIT-09 shortcode registration reviewed. EDIT-10 layouts unchanged. EDIT-11/12 playback code preserved; runtime pending. EDIT-13 editor CSS isolated; frontend optimization deferred. EDIT-14 preview isolation targeted; conflicts pending. EDIT-15 optional registration guard retained. EDIT-16 diagnostics added. EDIT-17 runtime and Plugin Check pending.

No database migration or mandatory dependency. Full PHP/WordPress matrix, jsQR provenance, 71 retained PHPCS exceptions, external consent and comprehensive security review remain open.

## Regression checklist
- Update and verify integrity, existing records and module settings.
- Test all 21 widgets with Live enabled, Elementor Free and Pro separately; save/reopen, duplicate, delete/reinsert, responsive controls and previews.
- Test all 20 native blocks and shortcodes; Hero Elementor-only; verify SSR preview and published page.
- Verify multiple carousels, one-click singles/albums, pause/resume, navigation-only arrows/dots/swipe, no page-load autoplay, persistent navigation, no duplicate dots or audio.
- Verify events calendar, YouTube, EPK, artist profiles, music library, design, tickets, mail, privacy, backup/migration and no Elementor installation.
- Verify 28 diagnostics and privacy-safe report, administrator access, all five Plugin Check categories.
