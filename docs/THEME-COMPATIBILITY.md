# Indie Empire 1.3.3.3 — Theme independence

> Historical development snapshot. Statements below describe that build; for current provenance, maintainer and release status, see [RELEASE-VERIFICATION.md](RELEASE-VERIFICATION.md). Earlier limitations and review gaps are not automatically resolved.
Baseline: 1.3.3.2.1. Targeted static review, not runtime certification.

## Findings and changes
- Public profile, EPK, event and card roots lacked consistent border-box sizing and shrink constraints. Added scoped sizing and wrapping in public.css; existing Design variables retained.
- Theme button minimum dimensions, margins, shadows and capitalization can distort player and carousel controls. Added scoped control sizing in player.css and integrations.css, preserving existing compact mobile controls.
- Embedded grids, hero buttons and video cards need shrinkable children. Added containment in integrations.css and youtube.css. Explicit full-width breakout modes remain unchanged.
- Existing public routes use get_header()/get_footer() directly. This is a potential block-theme integration gap; no template routing rewrite attempted because it requires live WordPress testing. Classic and block headers, footers, navigation and duplicate landmarks remain unverified.
- Existing persistent player modifies body padding and replaces content during partial navigation; fixed headers, sticky footers and theme-specific scripts require live testing. No JS changes.
- Empire Design and Live Design CSS variables and settings remain unchanged. No theme files, database schema, ticket or credential code changed.
- Compatibility Center adds child/standalone theme detection and explicit unverified layout status. Export contains no theme name, path or URL from these additions.

## Theme matrix
All eight targets pending runtime tests: Astra, Hello Elementor, GeneratePress, OceanWP, Kadence, Twenty Twenty-Five, Storefront, Villain Media Group. For each, test artist directory/profile, EPK, music, player, event details/cards, tickets, hero/carousel constrained and full-width, typography, header/footer, mobile and keyboard navigation. Switch themes on staging and verify records and design preferences persist. Test child themes separately.

## Scope status
TH-01/02: targeted CSS review and corrections; TH-05–10/12: scoped improvements, runtime pending; TH-03/04/11/13: runtime pending; TH-14: implemented; TH-15: static package verification only, Plugin Check pending. No claim of comprehensive isolation against arbitrary theme CSS or !important rules.

## Open release gates
Full PHP/WordPress matrix, broader 1.3.3.2 regression, jsQR provenance/licensing, 71 retained PHPCS exception reviews, external-service consent, comprehensive security review and all theme runtime tests remain open.
