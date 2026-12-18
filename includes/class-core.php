<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Core {
    const SCHEMA = 14;
    const OPTION = 'indie_empire_core';
    public static function activate($network_wide = false) {
        if (is_multisite() && $network_wide) {
            wp_die(esc_html__('Network-wide activation is not supported in this release. Activate on an individual site.', 'indie-empire'));
        }
        self::migrate();
    }
    public static function deactivate() { /* Preserve all records and settings. */ }
    public static function migrate() {
        Indie_Empire_Modules::initialize();
        $state = get_option(self::OPTION, false);
        if ($state === false) {
            add_option('ie_youtube_privacy','enhanced','',false);
            add_option('ie_privacy_retention',30,'',false);
            add_option(self::OPTION, ['schema'=>self::SCHEMA,'installed_at'=>gmdate('c'),'version'=>INDIE_EMPIRE_VERSION], '', false);
        } elseif (is_array($state) && (int)($state['schema'] ?? 0) <= self::SCHEMA && ($state['version'] ?? '') !== INDIE_EMPIRE_VERSION) {
            add_option('ie_youtube_privacy','standard','',false);
            add_option('ie_privacy_retention',0,'',false);
            $state['schema'] = self::SCHEMA;
            $state['version'] = INDIE_EMPIRE_VERSION;
            update_option(self::OPTION, $state, false);
        }
    }
    public static function boot() {
        require_once __DIR__ . "/class-roster.php";
        Indie_Empire_Roster::boot();
        require_once __DIR__ . "/class-music.php";
        Indie_Empire_Music::boot();
        require_once __DIR__ . "/class-relationships.php";
        Indie_Empire_Relationships::boot();
        require_once __DIR__ . "/class-public.php";
        Indie_Empire_Public::boot();
        require_once __DIR__ . "/class-press.php";
        Indie_Empire_Press::boot();
        require_once __DIR__ . "/class-media.php";
        Indie_Empire_Media::boot();
        require_once __DIR__ . "/class-youtube.php";
        Indie_Empire_YouTube::boot();
        require_once __DIR__ . "/class-player.php";
        Indie_Empire_Player::boot();
        require_once __DIR__ . "/class-design.php";
        Indie_Empire_Design::boot();
        require_once __DIR__ . "/class-integrations.php";
        Indie_Empire_Integrations::boot();
        require_once __DIR__ . "/class-live.php";
        Indie_Empire_Live::boot();
        require_once __DIR__ . "/class-live-design.php";
        Indie_Empire_Live_Design::boot();
        require_once __DIR__ . "/class-tickets.php";
        require_once __DIR__ . "/class-ticket-product.php";
        Indie_Empire_Tickets::boot();
        require_once __DIR__ . "/class-ticket-qr.php";
        require_once __DIR__ . "/class-ticket-issuance.php";
        Indie_Empire_Ticket_Issuance::boot();
        require_once __DIR__ . "/class-checkin.php";
        require_once __DIR__ . "/class-ticket-index.php";
        Indie_Empire_Ticket_Index::boot();
        Indie_Empire_Checkin::boot();
        require_once __DIR__ . "/class-ticket-reports.php";
        Indie_Empire_Ticket_Reports::boot();
        require_once __DIR__ . "/class-mail.php";
        Indie_Empire_Mail::boot();
        if (is_admin()) {
            Indie_Empire_Modules::boot();
            add_action('admin_init', [self::class,'migrate']);
            require_once __DIR__ . '/class-admin.php';
            Indie_Empire_Admin::boot();
            require_once __DIR__ . "/class-tools.php";
            Indie_Empire_Tools::boot();
        }
    }
    public static function modules() {
        return ['Roster','Music','Player','Press','Media','Design','Live','Booking','Access','Connect','Insights','SEO','Store','Links','Tools'];
    }
}
