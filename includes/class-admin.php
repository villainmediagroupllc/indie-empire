<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Admin {
    public static function boot() {
        require_once __DIR__ . '/class-setup.php';
        Indie_Empire_Setup::boot();
        add_action('admin_menu', [self::class,'menu'], 5);
        add_action('admin_enqueue_scripts', [self::class,'assets']);
        add_action('admin_menu',[self::class,'navigation'],110);
        add_action('admin_init',[self::class,'legacy_hubs']);
        add_filter('parent_file',[self::class,'navigation_parent']);
        add_filter('submenu_file',[self::class,'navigation_submenu'],10,2);
        add_action('admin_head',[self::class,'hide_group_entries']);
        add_action('admin_notices',[self::class,'navigation_header'],1);
        add_action('admin_enqueue_scripts',static function(){if(self::active_group()) wp_enqueue_style('ie-navigation',plugins_url('assets/admin.css',INDIE_EMPIRE_FILE),[],INDIE_EMPIRE_VERSION);});
    }
    private static $groups = [
        'ie-settings'=>['Settings','Empire Settings','Configuration & maintenance',['indie-empire-integrations'=>'Integrations','ie-mail'=>'Empire Mail','ie-integrity'=>'File Integrity','ie-event-migration'=>'Event Migration','ie-ticket-diagnostics'=>'Ticket Diagnostics','ie-privacy'=>'Privacy Center']],
        'ie-tickets-hub'=>['Tickets','Empire Tickets','Event admission & sales',['ie-ticket-sales'=>'Ticket Sales','ie-ticket-confirmations'=>'Ticket Confirmations','ie-checkin'=>'Check-In']],
    ];
    private static $available = [];
    public static function navigation() {
        if (!current_user_can('manage_options')) return;
        global $submenu;
        foreach (self::$groups as $hub=>$group) {
            $registered = array_column($submenu['indie-empire'] ?? [],2);
            $tabs = array_intersect_key($group[3],array_flip($registered));
            if (!$tabs) continue;
            self::$available[$hub]=$tabs;
            // Keep every registered submenu route intact for WordPress access and hook resolution.
            // Use the first available real page as the visible group entry.
            $first=array_key_first($tabs);
            foreach ($submenu['indie-empire'] as &$entry) {
                if ($entry[2]===$first) $entry[0]=$group[0];
            }
            unset($entry);

        }
    }
    public static function legacy_hubs() {
        global $pagenow;
        if ($pagenow !== 'admin.php' || !current_user_can('manage_options')) return;
 // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin navigation selection.
        $page=(is_string($_GET['page']??null)?sanitize_text_field(wp_unslash($_GET['page'])):'');
        if (!is_string($page) || !isset(self::$groups[$page])) return;
        $target=$page==='ie-settings' ? 'indie-empire-integrations' : 'ie-ticket-sales';
        wp_safe_redirect(admin_url('admin.php?page='.$target)); exit;
    }
    private static function active_group() {
        global $plugin_page;
        foreach (self::$available as $hub=>$tabs) if (isset($tabs[$plugin_page ?? ''])) return $hub;
        return '';
    }
    public static function navigation_parent($parent) { return self::active_group() ? 'indie-empire' : $parent; }
    public static function navigation_submenu($submenu,$parent) {
        $hub=self::active_group(); return $hub ? array_key_first(self::$available[$hub]) : $submenu;
    }
    public static function hide_group_entries() {
        if (!current_user_can('manage_options')) return;
        $selectors=[];
        foreach (self::$available as $tabs) foreach (array_slice(array_keys($tabs),1) as $slug) {
            $selectors[]='#toplevel_page_indie-empire .wp-submenu li:has(> a[href="admin.php?page='.$slug.'"])';
        }
        if ($selectors) echo '<style>'.implode(',', $selectors).'{display:none!important}</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- CSS selectors are assembled from fixed registered menu slugs; HTML escaping would alter CSS.
    }
    public static function navigation_header() {
        $hub=self::active_group();
        if ($hub && current_user_can('manage_options')) self::navigation_tabs($hub);
    }
    private static function navigation_tabs($hub) {
        if (!current_user_can('manage_options') || !isset(self::$available[$hub])) return;
        global $plugin_page;
        $group=self::$groups[$hub];
        echo '<div class="wrap ie-nav-hub"><div class="ie-nav-banner"><small>INDIE EMPIRE / '.esc_html(strtoupper($group[2])).'</small><h2>'.esc_html($group[1]).'</h2></div><nav class="ie-nav-tabs" aria-label="'.esc_attr($group[1]).'">';
        foreach (self::$available[$hub] as $slug=>$label) {
            $active=($plugin_page===$slug);
            echo '<a class="ie-nav-tab'.($active?' is-active':'').'"'.($active?' aria-current="page"':'').' href="'.esc_url(admin_url('admin.php?page='.$slug)).'">'.esc_html($label).'</a>';
        }
        echo '</nav></div>';
    }
    public static function menu() {
        add_menu_page(__('Empire HQ', 'indie-empire'),__('Indie Empire', 'indie-empire'),'manage_options','indie-empire',[self::class,'render'],'dashicons-album',58);
    }
    public static function assets($hook) {
        if ($hook !== 'toplevel_page_indie-empire' && strpos($hook, 'page_indie-empire-setup') === false && strpos($hook, 'page_indie-empire-modules') === false) return;
        wp_enqueue_style('indie-empire-admin',plugins_url('assets/admin.css',INDIE_EMPIRE_FILE),[],INDIE_EMPIRE_VERSION);
        wp_enqueue_script('indie-empire-setup',plugins_url('assets/setup.js',INDIE_EMPIRE_FILE),[],INDIE_EMPIRE_VERSION,true);
    }
    public static function render() {
        if (!current_user_can('manage_options')) wp_die(esc_html__('Access denied.','indie-empire'));
        $state = get_option(Indie_Empire_Core::OPTION, []);
        $state = is_array($state) ? $state : [];
        $theme = wp_get_theme();
        $rows = ['Plugin version'=>INDIE_EMPIRE_VERSION,'Database schema'=>(string)($state['schema'] ?? 'Not initialized'),'Installed (UTC)'=>$state['installed_at'] ?? 'Unknown','WordPress'=>get_bloginfo('version'),'PHP'=>PHP_VERSION,'ZIP support'=>class_exists('ZipArchive')?'Available':'Unavailable — JSON migration only','Fileinfo'=>function_exists('finfo_open')?'Available':'Unavailable — media import may be restricted','Multisite'=>is_multisite()?'Individual site activation only':'Single site','Theme'=>$theme->get('Name'),'HTTPS'=>is_ssl()?'Enabled':'Not detected','PHP memory limit'=>ini_get('memory_limit'),'Maximum upload'=>size_format(wp_max_upload_size()),'Permalinks'=>get_option('permalink_structure') ?: 'Plain','Elementor'=>defined('ELEMENTOR_VERSION')?ELEMENTOR_VERSION:'Not active (optional)','Debug mode'=>WP_DEBUG?'Enabled':'Disabled','External object cache'=>wp_using_ext_object_cache()?'Active':'Not active','Database queries so far'=>(string)get_num_queries(),'Request elapsed so far (ms)'=>number_format_i18n(timer_stop(0,6)*1000,1),'Peak PHP memory so far'=>size_format(memory_get_peak_usage(true))];
        ?>
        <div class="wrap ie-hq"><header class="ie-header"><div class="ie-brand">INDIE <span>EMPIRE</span></div><p>Your Music. Your Business. Your Empire.</p><small>DEVELOPED BY VILLAIN MEDIA GROUP</small></header>
        <h1>Empire HQ</h1><p>Your independent music business management platform.</p>
        <?php Indie_Empire_Setup::summary(); ?><div class="ie-grid"><section class="ie-panel"><h2>Core status</h2><strong><?php echo (int)($state['schema'] ?? 0) === Indie_Empire_Core::SCHEMA ? 'Initialized' : 'Schema requires review'; ?></strong><p>Version <?php echo esc_html(INDIE_EMPIRE_VERSION); ?></p></section><section class="ie-panel"><h2>Data protection</h2><strong>Preserve by default</strong><p>Deactivation and removal do not intentionally erase stored settings.</p></section></div>
        <section class="ie-panel"><h2>System diagnostics</h2><table class="widefat striped"><tbody><?php foreach($rows as $key=>$value): ?><tr><th scope="row"><?php echo esc_html($key); ?></th><td><?php echo esc_html((string)$value); ?></td></tr><?php endforeach; ?></tbody></table></section>
        <section class="ie-panel"><h2>Module manager</h2><p><?php echo esc_html((string)count(array_intersect(Indie_Empire_Modules::enabled(),Indie_Empire_Modules::AVAILABLE))); ?> of 8 available modules selected.</p><a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=indie-empire-modules')); ?>">Manage modules</a></section></div>
        <?php
    }
}
