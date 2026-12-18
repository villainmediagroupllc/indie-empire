<?php
/**
 * Plugin Name: Indie Empire
 * Description: Modular music, event and ticket management for independent labels and artists.
 * Version: 1.4.1
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: Villain Media Group
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: indie-empire
 */
if (!defined('ABSPATH')) exit;
define('INDIE_EMPIRE_VERSION', '1.4.1');
define('INDIE_EMPIRE_FILE', __FILE__);
define('INDIE_EMPIRE_REQUIRED_FILES', [
    'assets/admin.css',
    'assets/integrity.css',
    'includes/class-integrity.php',
    'includes/class-event-backup.php',
    'integrity-manifest.json',
    'assets/blocks.js',
    'assets/design-admin.css',
    'assets/design-admin.js',
    'assets/design.css',
    'assets/integrations-admin.js',
    'assets/integrations.css',
    'assets/integrations.js',
    'assets/media.js',
    'assets/music.js',
    'assets/player.css',
    'assets/player.js',
    'assets/navigation.js',
    'assets/press.js',
    'assets/public.css',
    'assets/roster.js',
    'assets/setup.js',
    'assets/tools.css',
    'assets/youtube-admin.css',
    'assets/youtube-admin.js',
    'assets/youtube.css',
    'assets/youtube.js',
    'includes/class-admin.php',
    'includes/class-core.php',
    'includes/class-privacy.php',
    'includes/class-credentials.php',
    'includes/class-design.php',
    'includes/class-health.php',
    'includes/class-compatibility.php',
    'includes/class-integration-widget.php',
    'includes/class-integrations.php',
    'includes/class-event-widgets.php',
    'includes/class-media.php',
    'includes/class-live.php',
    'includes/class-tickets.php',
    'includes/class-ticket-product.php',
    'assets/ticket-product.css',
    'includes/class-ticket-qr.php',
    'includes/class-ticket-issuance.php',
    'includes/class-checkin.php',
    'includes/class-ticket-index.php',
    'includes/class-ticket-reports.php',
    'assets/checkin.js',
    'assets/live-design.css',
    'assets/live-design-admin.css',
    'assets/live-design-admin.js',
    'includes/class-live-design.php',
    'assets/jsQR.js',
    'includes/class-mail.php',
    'includes/class-migration.php',
    'includes/class-modules.php',
    'includes/class-music.php',
    'includes/class-player.php',
    'includes/class-press.php',
    'includes/class-public.php',
    'includes/class-native-template.php',
    'includes/class-relationships.php',
    'includes/class-roster.php',
    'includes/class-setup.php',
    'includes/class-tools.php',
    'includes/class-youtube.php',
]);
/** Preflight before any module registers hooks or changes options. */
function indie_empire_preflight() {
    $missing = [];
    foreach (INDIE_EMPIRE_REQUIRED_FILES as $file) {
        $path = __DIR__ . '/' . $file;
        if (!is_file($path) || !is_readable($path)) $missing[] = $file;
    }
    if (version_compare(PHP_VERSION, '8.1', '<')) $missing[] = 'PHP 8.1 or newer required';
    if (version_compare(get_bloginfo('version'), '6.5', '<')) $missing[] = 'WordPress 6.5 or newer required';
    return $missing;
}
function indie_empire_startup_notice($issues) {
    $notice = static function() use ($issues) {
        if (!current_user_can('activate_plugins') && !current_user_can('manage_network_plugins')) return;
        echo '<div class="notice notice-error"><p>' . esc_html('Indie Empire could not initialize. Check minimum WordPress and PHP requirements and reinstall the complete plugin package if files are missing. No data has been intentionally deleted. Details: ' . implode(', ', $issues)) . '</p></div>';
    };
    add_action('admin_notices', $notice);
    add_action('network_admin_notices', $notice);
}
function indie_empire_load_core() {
    require_once __DIR__ . '/includes/class-core.php';
    require_once __DIR__ . '/includes/class-modules.php';
}
register_activation_hook(__FILE__, static function($network_wide = false) {
    $issues = indie_empire_preflight();
    if ($issues) wp_die(esc_html('Indie Empire activation blocked: ' . implode(', ', $issues)));
    try { indie_empire_load_core(); Indie_Empire_Core::activate($network_wide); }
    catch (Throwable $e) { wp_die(esc_html('Indie Empire activation failed. Check the server error log and reinstall the complete package.')); }
});
register_deactivation_hook(__FILE__, static function() { require_once __DIR__.'/includes/class-lifecycle.php'; Indie_Empire_Lifecycle::deactivate(); });
add_action('plugins_loaded', static function() {
    if (version_compare(PHP_VERSION, '8.1', '<') || version_compare(get_bloginfo('version'), '6.5', '<')) {
        indie_empire_startup_notice(indie_empire_preflight());
        return;
    }
    if (is_readable(__DIR__ . '/includes/class-integrity.php')) {
        require_once __DIR__ . '/includes/class-integrity.php';
        Indie_Empire_Integrity::boot();
    }
    $issues = indie_empire_preflight();
    if ($issues) { indie_empire_startup_notice($issues); return; }
    try { require_once __DIR__ . "/includes/class-credentials.php"; add_action("admin_init", [Indie_Empire_Credentials::class,"migrate"]); add_action("admin_notices", [Indie_Empire_Credentials::class,"notice"]); require_once __DIR__."/includes/class-lifecycle.php"; Indie_Empire_Lifecycle::boot(); indie_empire_load_core(); Indie_Empire_Core::boot(); require_once __DIR__ . "/includes/class-event-backup.php"; Indie_Empire_Event_Backup::boot(); require_once __DIR__ . "/includes/class-privacy.php"; Indie_Empire_Privacy::boot(); }
    catch (Throwable $e) {
        indie_empire_startup_notice(['Initialization error (' . get_class($e) . ' in ' . basename($e->getFile()) . ':' . $e->getLine() . ').']);
    }
});
