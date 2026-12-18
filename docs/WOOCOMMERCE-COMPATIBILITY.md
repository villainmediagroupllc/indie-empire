# WooCommerce compatibility — 1.3.3.5

Source review, not runtime certification. WooCommerce remains optional.

- WC-01/02/18: Tickets::ready checks WooCommerce and product API; issuance and privacy guard order APIs. Activation/deactivation tests remain necessary.
- WC-03/04: issuance, index, check-in, reports and privacy use WooCommerce order APIs. Advisory locks and admission options remain unchanged. No HPOS compatibility declaration added; full audit and runtime matrix pending.
- WC-05/06: classic add-to-cart/cart validation and line-item snapshot hooks retained. Store API checkout now validates all ticket lines and aggregate event limits before writing missing snapshots; rejects missing products or changed associations when an existing snapshot identifies a ticket. This is not a transactional write guarantee. Store API hook timing must be tested on installed WooCommerce versions.
- WC-07/08/09: existing checkout and payment hooks retained; guest and registered purchases, asynchronous gateways and payment retries need runtime tests.
- WC-10: existing simple virtual stock-managed product rules, sale windows and event limits retained. Test mixed categories and stock exhaustion.
- WC-11/12/13: existing paid-order checks, advisory lock, ticket metadata, email retry and PDF authorization retained. Test duplicate callbacks and guest downloads.
- WC-14/15/16: existing paid status, item quantity refund and amount-only refund checks retained; test partial/full refunds, failed/cancelled orders and redemption races.
- WC-17: existing reports and attendance APIs retained; test totals and refunds under both storage modes.
- WC-19: version, order API and Store API exception availability diagnostics added; no external requests.
- WC-20: syntax and archive validation only; Plugin Check and runtime regression pending.

No schema changes, payment gateway changes, fees, new dependencies or new scanner suppressions. Existing ticket tokens, mail credentials, player assets and theme/editor integrations untouched.

Release gates: WordPress/PHP matrix, Elementor Pro, comprehensive Plugin Check, jsQR provenance, individual PHPCS exception review, external service consent, comprehensive security review. No live WordPress/WooCommerce instance available. No public submission.
