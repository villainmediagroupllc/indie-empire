# Indie Empire 1.3.3.6.2 — Navigation integration

> Historical development snapshot. Statements below describe that build; for current provenance, maintainer and release status, see [RELEASE-VERIFICATION.md](RELEASE-VERIFICATION.md). Earlier limitations and review gaps are not automatically resolved.

Baseline: 1.3.3.6.1. User screenshots confirm player present on both pages, one recognized region on homepage and zero on Music page, Elementor config undefined on homepage and present on Music page. Exact live markup unavailable.

Changes: semantic main/role, explicit content IDs, block post content and Elementor page roots; reject ambiguous roots and regions containing player. Distinct fallback diagnostics. Conservative static builder widget allowlist (ie-/ie_ prefixes), reject settings and unsupported widgets; retain strict asset equality, wrapper checks, transactional routes, forms, scripts, iframe and interactive block checks. No Elementor config fabrication or dequeue. Integration assets inspected: own scripts only; underlying Elementor configuration issue unresolved. Existing audio engine, ticket code and database untouched.

Limitations: homepage-to-Music may still fall back due to differing Elementor assets/configuration or wrappers. This is not a verified restoration. Full browser testing and live HTML/asset inspection required. No new dependencies or scanner suppressions. Existing release gates remain open.

QA: update and integrity; homepage to Music and back while playing; artist/EPK/event navigation; queue, timestamp, volume, repeat/shuffle; carousel; Elementor and block rendering; checkout and ticket PDFs; Chrome/Firefox/Edge/Safari/mobile; all Plugin Check categories. Capture new fallback reason if playback stops.
