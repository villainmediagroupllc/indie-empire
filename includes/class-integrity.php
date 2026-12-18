<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Integrity {
    const HOOK = 'ie_integrity_daily';
    const OPTION = 'ie_integrity_result';
    public static function boot() {
        add_action('admin_menu', [self::class,'menu'], 99);
        add_action('admin_notices', [self::class,'notice']);
        add_action('admin_post_ie_integrity_scan', [self::class,'manual']);
        add_action('admin_post_ie_integrity_report', [self::class,'download']);
        add_action(self::HOOK, [self::class,'scan']);
        add_action('init', static function() {
            if (!wp_next_scheduled(self::HOOK)) wp_schedule_event(time()+300,'daily',self::HOOK);
        });
    }
    public static function inspect($root, $manifest) {
        $issues=[]; $checked=0;
        if (!is_array($manifest) || !$manifest) return ['checked'=>0,'issues'=>[['file'=>'integrity-manifest.json','status'=>'Invalid manifest']]];
        foreach ($manifest as $file=>$hash) {
            if (!is_string($file) || !preg_match('~\A(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_.-]+\z~D',$file) || in_array(basename($file),['.','..'],true) || !is_string($hash) || !preg_match('/\A[a-f0-9]{64}\z/D',$hash)) { $issues[]=['file'=>'integrity-manifest.json','status'=>'Invalid entry']; continue; }
            $path=$root.'/'.$file; $checked++;
            if (is_link($path)) $status='Unexpected symbolic link';
            elseif (!is_file($path)) $status='Missing';
            elseif (!is_readable($path)) $status='Unreadable';
            else { $actual=@hash_file('sha256',$path); $status=$actual===false?'Unreadable':(hash_equals($hash,$actual)?'':'Modified'); }
            if ($status) $issues[]=['file'=>$file,'status'=>$status];
        }
        return ['checked'=>$checked,'issues'=>$issues];
    }
    public static function scan() {
        $root=dirname(__DIR__); $raw=@file_get_contents($root.'/integrity-manifest.json');
        $result=self::inspect($root,$raw===false?null:json_decode($raw,true));
        $result['version']=INDIE_EMPIRE_VERSION; $result['time']=time();
        update_option(self::OPTION,$result,false); return $result;
    }
    private static function authorize($action) {
        if (!current_user_can('manage_options')) wp_die(esc_html__('Access denied.', 'indie-empire'), '', ['response'=>403]);
        check_admin_referer($action);
    }
    public static function manual() {
        self::authorize('ie_integrity_scan'); self::scan();
        wp_safe_redirect(admin_url('admin.php?page=ie-integrity')); exit;
    }
    public static function download() {
        self::authorize('ie_integrity_report'); $result=self::scan();
        nocache_headers(); header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="indie-empire-integrity.json"');
        echo wp_json_encode($result,JSON_PRETTY_PRINT); exit;
    }
    public static function menu() {
        $parent=isset($GLOBALS['admin_page_hooks']['indie-empire'])?'indie-empire':'tools.php';
        $hook=add_submenu_page($parent,__('Empire File Integrity', 'indie-empire'),__('File Integrity', 'indie-empire'),'manage_options','ie-integrity',[self::class,'page']);
        add_action('admin_enqueue_scripts',static function($current) use ($hook) {
            if ($current===$hook) wp_enqueue_style('ie-integrity',plugins_url('assets/integrity.css',INDIE_EMPIRE_FILE),[],INDIE_EMPIRE_VERSION);
        });
    }
    public static function notice() {
        if (!current_user_can('manage_options')) return;
        $r=get_option(self::OPTION,[]);
        if (!empty($r['issues']) && ($r['version']??'')===INDIE_EMPIRE_VERSION) echo '<div class="notice notice-warning"><p>Indie Empire detected file integrity issues. Review File Integrity in Indie Empire or Tools. No files were changed.</p></div>';
    }
    public static function page() {
        if (!current_user_can('manage_options')) return;
        $r=get_option(self::OPTION,[]); $fresh=($r['version']??'')===INDIE_EMPIRE_VERSION;
        echo '<div class="wrap ie-integrity"><header><small>INDIE EMPIRE / SECURITY</small><h1>Empire File Integrity</h1><p>Non-destructive release checksum verification</p></header><section><h2>'.esc_html(!$fresh?'Scan required':(empty($r['issues'])?'All monitored files match':'Integrity issues detected')).'</h2>';
        if ($fresh) {
            echo '<p>Last scan: '.esc_html(wp_date('Y-m-d H:i:s T',(int)$r['time'])).' · Files checked: '.esc_html((string)$r['checked']).' · Issues: '.esc_html((string)count($r['issues'])).'</p>';
            if ($r['issues']) { echo '<table class="widefat striped"><thead><tr><th>File</th><th>Status</th></tr></thead><tbody>'; foreach($r['issues'] as $i) echo '<tr><td>'.esc_html($i['file']).'</td><td>'.esc_html($i['status']).'</td></tr>'; echo '</tbody></table>'; }
        }
        echo '<div class="ie-integrity-actions">';
        foreach (['scan'=>'Run integrity scan','report'=>'Download fresh diagnostic report'] as $action=>$label) { echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="ie_integrity_'.esc_attr($action).'">'; wp_nonce_field('ie_integrity_'.$action); submit_button($label,$action==='scan'?'primary':'secondary','submit',false); echo '</form>'; }
        echo '</div></section><section><h2>Recovery guidance</h2><p>Back up your website before reinstalling the complete matching release package. Do not delete database records. If files repeatedly disappear, contact your hosting provider. This monitor does not repair files, detect every compromise, or authenticate the manifest itself. Daily scans depend on WP-Cron.</p></section></div>';
    }
}
