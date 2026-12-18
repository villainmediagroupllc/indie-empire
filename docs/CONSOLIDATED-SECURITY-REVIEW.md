# Consolidated security review — 1.3.2.8

> Historical development snapshot. Statements below describe that build; for current provenance, maintainer and release status, see [RELEASE-VERIFICATION.md](RELEASE-VERIFICATION.md). Earlier limitations and review gaps are not automatically resolved.

Baseline 1.3.2.7. Staging candidate, not security certification.

## Changes
- Credential availability now checks openssl_get_cipher_methods exists, and fallback configuration keys must be strings before strlen. Existing ciphertext format and key derivation unchanged.
- Public ticket download explicitly rejects empty order keys before comparison. Existing nonempty keys and tokens unchanged.

## Source observations and limitations
- Ticket download: exact token regex, hash_equals order key and token, paid order and item/refund validation; no session nonce by design. Bearer URLs may appear in infrastructure logs. Concurrent refund/download behavior unverified.
- Player REST: public GET checks module and published, non-password-protected release; public audio URLs are not DRM. Numeric coercion and attachment visibility deserve further review.
- Mail retry: POST, manage_options, nonce and edit_shop_order checks observed. HPOS runtime not tested.
- Credentials: AES-GCM, random IV, tag, site/type AAD, explicit config or HKDF; legacy plaintext fallback and nontransactional migration remain. API key appears in outbound Google request URL; third-party HTTP debugging may expose it.
- Database concurrency, privacy, migration, accessibility, external service consent and remaining administrative routes: no comprehensive independent validation in this build. Previous staging results do not establish all negative cases.
- jsQR provenance: registry download attempted, DNS resolution failed. Exact upstream bytes and NOTICE obligations remain unverified.
- All 71 prior PHPCS directives retained; prior individual inventory in docs/SCANNER-EXCEPTION-REVIEW.md. Full independent data-flow review remains incomplete. No new suppressions.

## Release gates
Fresh Plugin Check, regression tests, HPOS, complete exception review, external service consent, jsQR provenance, independent security review. Do not submit as publicly ready.
