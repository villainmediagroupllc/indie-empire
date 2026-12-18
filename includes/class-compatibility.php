<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Compatibility {
    static function boot() { add_action('admin_post_ie_compatibility_export',[self::class,'export']); }
    static function allowed() { return current_user_can('manage_options') && Indie_Empire_Modules::is_enabled('Tools'); }
    static function report() {
        global $wpdb;
        $rows=[];
        $add=static function($name,$value,$status,$advice) use (&$rows) { $rows[]=['check'=>$name,'value'=>$value,'status'=>$status,'guidance'=>$advice]; };
        $wp=get_bloginfo('version');
        $add('WordPress',$wp,version_compare($wp,'6.5','>=')?'Detected':'Warning','Minimum declared version: 6.5. Detection is not certification.');
        $add('PHP',PHP_VERSION,version_compare(PHP_VERSION,'8.1','>=')?'Detected':'Warning','Minimum declared version: 8.1. Use a maintained PHP release.');
        $add('WordPress minimum','6.5','Declared','Minimum requirement, not a verified runtime matrix.');
        $add('PHP minimum','8.1','Declared','Minimum requirement, not a verified runtime matrix.');
        $debug=defined('WP_DEBUG') && WP_DEBUG;
        $display=defined('WP_DEBUG_DISPLAY') && WP_DEBUG_DISPLAY;
        $log=defined('WP_DEBUG_LOG') && WP_DEBUG_LOG;
        $add('WP_DEBUG',$debug?'Enabled':'Disabled',$debug?'Warning':'Detected','Enable only for controlled troubleshooting.');
        $add('WP_DEBUG_DISPLAY',$display?'Enabled':'Disabled',$debug&&$display?'Warning':'Detected','Disable public error display in production; actual PHP display settings may differ.');
        $add('WP_DEBUG_LOG',$log?'Configured':'Not configured','Detected','Log destinations are deliberately omitted. Verify log access restrictions.');
        $add('Runtime compatibility','Not certified','Not tested','Version detection and syntax checks do not establish runtime compatibility.');
        $add('Database',$wpdb->db_version(),'Detected','Database version reported by WordPress; engine and concurrency tests are separate.');
        $add('Database charset',sanitize_key((string)$wpdb->charset),'Detected','Configured WordPress connection charset; verify actual table encodings separately.');
        $add('Database collation',sanitize_key((string)$wpdb->collate)?:'Default','Detected','Configured collation only; no schema changes are performed.');
        $add('Database advisory locks','Runtime test required','Not tested','Paid ticket issuance and check-in require connection-scoped advisory locks; no lock probe is performed.');
        $add('Private temporary directory',Indie_Empire_Migration::private_temp_dir()?'Candidate available':'Unavailable','Not tested','Known public roots are excluded; actual writes, permissions and web aliases require host verification. No paths exported.');
        $add('PHP POST limit',(string)ini_get('post_max_size'),'Detected','Uploads must fit the effective request limit.');
        $add('PHP GD',extension_loaded('gd')?'Available':'Unavailable','Optional','Image conversion may use GD or Imagick.');
        $add('PHP Imagick',extension_loaded('imagick')?'Available':'Unavailable','Optional','Image conversion may use Imagick or GD.');
        $add('PHP iconv',function_exists('iconv')?'Available':'Unavailable','Optional','PDF text transliteration uses iconv when available.');
        $add('Integrity cron',wp_next_scheduled('ie_integrity_daily')?'Scheduled':'Not scheduled','Not tested','A scheduled event does not prove execution.');
        $add('Privacy cron',wp_next_scheduled('ie_privacy_daily')?'Scheduled':'Not scheduled','Not tested','Verify execution and configured retention on staging.');
        $add('Filesystem access','Runtime test required','Not tested','Verify private writes, upload permissions and cleanup; no write probe or ownership details exported.');
        $add('HTTPS',is_ssl()?'Yes':'No',is_ssl()?'Detected':'Warning','Use HTTPS for credentials and camera check-in.');
        $add('REST API',function_exists('rest_url')?'API present':'Unavailable','Not tested','Test public player requests in the browser; no loopback request is made.');
        $add('WP Cron',defined('DISABLE_WP_CRON')&&DISABLE_WP_CRON?'Built-in spawning disabled':'Built-in spawning allowed','Not tested','Verify scheduled tasks execute, including external cron if configured.');
        $add('PHP memory limit',(string)ini_get('memory_limit'),'Detected','Large exports may need more memory.');
        $add('PHP execution limit',(string)ini_get('max_execution_time'),'Detected','Large imports may need more execution time.');
        $add('Upload limit',(string)size_format(wp_max_upload_size()),'Detected','Import limits also depend on plugin archive restrictions.');
        $crypto=class_exists('Indie_Empire_Credentials')&&Indie_Empire_Credentials::available();
        $zip=class_exists('ZipArchive'); $fileinfo=class_exists('finfo');
        foreach ([['Credential encryption',$crypto,'Check OpenSSL AES-GCM and server key configuration. Never share keys.'],['ZIP Archive',$zip,'Enable PHP ZipArchive for ZIP migration; JSON export remains available.'],['Fileinfo',$fileinfo,'Enable Fileinfo for media import validation.']] as $check) $add($check[0],$check[1]?'Available':'Unavailable',$check[1]?'Detected':'Warning',$check[2]);
        $elementor=did_action('elementor/loaded')||defined('ELEMENTOR_VERSION');
        $woo=class_exists('WooCommerce')&&function_exists('wc_get_product');
        $add('Elementor',$elementor?'Detected':'Not detected','Optional','Blocks and shortcodes do not require Elementor.');
        $add('Elementor Pro',defined('ELEMENTOR_PRO_VERSION')?'Detected':'Not detected','Optional','Premium features are not required; test editor and published layouts separately.');
        $add('Block editor',function_exists('register_block_type')?'API present':'Unavailable','Not tested','Server-rendered previews are noninteractive; verify published blocks and shortcodes.');
        $add('WooCommerce',$woo?'Detected':'Not detected','Optional','Required only for integrated paid tickets.');
        $util='Automattic\\WooCommerce\\Utilities\\OrderUtil';
        $hpos=$woo&&is_callable([$util,'custom_orders_table_usage_is_enabled'])?($util::custom_orders_table_usage_is_enabled()?'Enabled':'Disabled'):'Not detected';
        $add('WooCommerce HPOS',$hpos,'Not tested','Verify issuance, retries and redemption with the selected order storage.');
        $add('WooCommerce version',$woo&&defined('WC_VERSION')?WC_VERSION:'Not detected','Optional','Version detection does not certify gateway or checkout compatibility.');
        $add('WooCommerce order API',$woo&&function_exists('wc_get_order')&&function_exists('wc_get_orders')?'Available':'Not detected','Optional','Order APIs are required for integrated ticket issuance and reporting.');
        $add('WooCommerce Store API',$woo&&class_exists('Automattic\\WooCommerce\\StoreApi\\Exceptions\\RouteException')?'Exception API present':'Not detected','Not tested','Test block checkout and classic checkout independently.');
        $add('Persistent object cache',wp_using_ext_object_cache()?'Detected':'Not detected','Optional','Test cache consistency separately.');
        $add('Multisite',is_multisite()?'Yes':'No',is_multisite()?'Warning':'Detected','Network-wide activation is not a declared supported configuration.');
        $add('Theme type',function_exists('wp_is_block_theme')&&wp_is_block_theme()?'Block':'Classic','Detected','Test layouts with the active theme.');
        $add('Theme relationship',is_child_theme()?'Child theme':'Standalone theme','Detected','Switch themes only on staging; plugin records are separate from theme settings.');
        $add('Theme layout verification','Not certified','Not tested','Test classic and block headers, footers, embedded layouts and viewport-wide widgets.');
        $modules=[]; $enabled=Indie_Empire_Modules::enabled();
        foreach(Indie_Empire_Core::modules() as $module) {
            $implemented=in_array($module,['Roster','Music','Player','Press','Media','Design','Tools','Live'],true);
            $on=in_array($module,$enabled,true);
            $modules[]=['module'=>$module,'status'=>!$on?'Disabled':(!$implemented?'Planned':($module==='Live'&&!$woo?'Selected — paid tickets unavailable':'Selected — runtime untested'))];
        }
        return ['format'=>'indie-empire-compatibility-1','plugin_version'=>INDIE_EMPIRE_VERSION,'checks'=>$rows,'modules'=>$modules];
    }
    static function screen() {
        if(!self::allowed()) return;
        $report=self::report();
        echo '<section class="ie-health" id="ie-compatibility"><h2>Empire Compatibility Center</h2><p>Read-only environment detection. No external requests, configuration changes or compatibility certification.</p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="ie_compatibility_export">';
        wp_nonce_field('ie_compatibility_export');
        echo '<button type="submit" class="button button-primary">Export compatibility report (JSON)</button></form><div class="ie-compat-table"><table class="widefat striped"><caption>System environment and optional integrations</caption><thead><tr><th scope="col">Check</th><th scope="col">Detected value</th><th scope="col">Status</th><th scope="col">Guidance</th></tr></thead><tbody>';
        foreach($report['checks'] as $row) { echo '<tr><th scope="row">'.esc_html($row['check']).'</th><td>'.esc_html($row['value']).'</td><td>'.esc_html($row['status']).'</td><td>'.esc_html($row['guidance']).'</td></tr>'; }
        echo '</tbody></table></div><h3>Module readiness</h3><p>Selection and dependency indicators only; not functional test results.</p><table class="widefat striped"><thead><tr><th scope="col">Module</th><th scope="col">Status</th></tr></thead><tbody>';
        foreach($report['modules'] as $row) echo '<tr><th scope="row">'.esc_html($row['module']).'</th><td>'.esc_html($row['status']).'</td></tr>';
        echo '</tbody></table></section>';
    }
    static function export() {
        if(!self::allowed()||(is_string($_SERVER['REQUEST_METHOD']??null)?sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'])):'')!=='POST') wp_die(esc_html__('Forbidden', 'indie-empire'),'',['response'=>403]);
        check_admin_referer('ie_compatibility_export');
        nocache_headers(); header('Cache-Control: private, no-store, max-age=0'); header('X-Content-Type-Options: nosniff'); header('Content-Disposition: attachment; filename="indie-empire-compatibility.json"');
        wp_send_json(self::report(),200,JSON_PRETTY_PRINT);
    }
}
