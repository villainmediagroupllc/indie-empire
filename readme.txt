=== Indie Empire ===
Contributors: villainmediagroup
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.4.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
Tags: music, artists, events, tickets, epk

Modular music business management for independent labels and artists.

== Description ==
Indie Empire provides modular tools for independent labels and artists to manage music, artist profiles, press kits and events. Integrated paid ticketing requires WooCommerce. Elementor is optional.

== Installation ==
Back up the WordPress database and uploads. Upload the plugin ZIP through Plugins > Add New > Upload Plugin. Activate on an individual site, not network-wide. Open Indie Empire and configure business identity and modules. Roster and Music are mandatory; Elementor Free is optional. ZIP migration requires ZipArchive; media import requires Fileinfo. PHP 8.1 and WordPress 6.5 are minimum declared requirements, not a certified compatibility matrix.

== Features ==
Artist and group roster, releases and tracks, automatic relationships, public profiles, EPKs, media, inline and persistent players, unified discography and album tracklist, design settings, Elementor widgets, blocks and shortcodes, export/import and Health Center. Empire Live supports event listings, ticket management, QR check-in and reporting. Integrated paid tickets require WooCommerce. Deactivation preserves content and settings and attempts temporary migration cleanup. Deletion preserves content, orders, tickets and assignments, removes stored integration secrets and diagnostics, disables SMTP and revokes the door-staff role check-in capability. Review staff permissions before re-enabling check-in after reinstall. Locked or inaccessible temporary files may require manual cleanup.

== Frequently Asked Questions ==
= Is Elementor required? =
No. Blocks and shortcodes are available without Elementor.
= Is WooCommerce required? =
Only for integrated paid ticket purchasing and issuance.
= Does deactivation delete my records? =
No. Back up the database and uploads before updates or migration.

== External services and privacy ==
Optional YouTube integration requests public feeds from youtube.com and, when configured, YouTube Data API v3 from googleapis.com using channel or playlist identifiers and the supplied API key. In standard privacy mode, video thumbnails may load from i.ytimg.com before playback. Enhanced privacy mode uses local placeholders and a visitor notice; server-side feed/API requests can still occur. Activating an embedded video connects the visitor to YouTube. See https://www.youtube.com/t/terms and https://policies.google.com/privacy.
Optional SMTP sends email and ticket information through the administrator-selected mail provider; consult that provider's terms and privacy policy. WooCommerce and its configured payment providers handle paid checkout. Ticket records, admission credentials and staff audit records are stored on the site; migration snapshots may contain sensitive credentials. Keep backups private. SMTP and YouTube credentials use authenticated encryption when available; legacy plaintext is retained if migration fails. Review the site's privacy notice before enabling these features.

Empire Privacy Center integrates with WordPress personal data requests, provides optional age-based mail diagnostic cleanup and privacy policy guidance. Ticket and accounting records are retained; downloaded snapshots require separate handling. The persistent player uses browser sessionStorage for release ID, track index, playback position, volume, mute, shuffle, repeat and minimized state. Clearing site session storage removes these preferences.

YouTube embeds use www.youtube-nocookie.com; standard-mode thumbnails may connect to i.ytimg.com before playback. Browser requests disclose network information to the service. User-configured remote media URLs may also contact their respective hosts. YouTube API terms: https://developers.google.com/youtube/terms/api-services-terms-of-service . Camera decoding uses browser APIs or local jsQR; ticket validation contacts the site's WordPress server.

== Credential protection ==
AES-256-GCM requires PHP OpenSSL. By default the encryption key is derived from configured AUTH_KEY and SECURE_AUTH_KEY (not database salts). For a dedicated key define IE_CREDENTIAL_KEY in wp-config.php as 64 random hexadecimal characters before storing credentials. Generate securely, e.g. with PHP bin2hex(random_bytes(32)). Keep the key and configuration separately from database backups. Changing keys or site IDs can make encrypted credentials unreadable; restore the original configuration or re-enter credentials. Do not downgrade without restoring a compatible backup. IE_SMTP_PASSWORD and IE_YOUTUBE_API_KEY override stored values. Legacy values are blocked until encrypted or replaced by a server configuration override, with an administrator warning; new nonempty credentials cannot be saved without encryption. Migration runs on admin initialization. Old backups may still contain plaintext. Encryption does not protect against server compromise or third-party HTTP debugging plugins.

== Licensing and source ==
Project code is declared GPL-2.0-or-later. Project source and development: https://github.com/villainmediagroupllc/indie-empire . Bundled jsQR matches the independently verified official npm jsqr 1.4.0 distribution and its corresponding source byte for byte. It is licensed Apache-2.0. Apache-2.0 is compatible with GPLv3, not GPLv2-only; the project or-later grant permits combined distribution under GPLv3 where required. Exact jsQR source: https://github.com/cozmo/jsQR/tree/49a9633931fb8030ac2fc9cecc121d6e5a19f9a3 . See docs/THIRD-PARTY-NOTICES.md, SBOM.json, docs/BUILD.md and docs/RELEASE-VERIFICATION.md.

== Security reporting ==
Report suspected security vulnerabilities privately to villainmediagroupllc@gmail.com. Please do not post exploit details in public issues or include actual credentials, ticket tokens or personal data.

== Public media and retention ==
Unpublishing an EPK or release does not revoke direct access to public WordPress attachment URLs. Do not upload confidential files to public media storage. Staff admission records and assignments may be retained for security and accountability; privacy requests do not automatically erase them.

== Screenshots ==
1. Empire HQ dashboard: business identity, plugin status, data protection, and diagnostics.
2. Empire Roster: manage solo artists, groups, producers, and roster status.
3. Empire Music: manage and publish music releases.
4. Empire Press: configure an electronic press kit, custom PDF, career highlights, media links, and booking details.
5. Public artist profile with biography, social links, and discography.
6. Web EPK with biography, catalog statistics, career highlights, and booking information.
7. Public music catalog with release artwork and the persistent audio player.
8. Empire Live: manage and publish events.

== Changelog ==
= 1.4.1 =
* Include uploaded custom EPK PDFs in portable exports and safely remap only restored PDF attachments on import.
* Clear unresolved PDF references, unpublish affected PDF-only EPKs and retain web EPKs in combined mode.

= 1.4.0 =
* Modular artist, music, press kit, media, design, event and ticket management.
* Persistent and inline music playback, Elementor integration and WooCommerce ticketing.
* Improved privacy disclosures, migration safeguards, input validation and translation readiness.
* Conditional navigation asset loading and implemented-module selection.
