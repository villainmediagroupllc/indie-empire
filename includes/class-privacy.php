<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Privacy {
    const RETENTION = 'ie_privacy_retention';
    const AUDIT = 'ie_privacy_audit';
    static function boot() {
        add_action('admin_menu',[self::class,'menu']);
        add_action('admin_init',[self::class,'policy']);
        add_action('admin_post_ie_privacy_save',[self::class,'save']);
        add_action('ie_privacy_daily',[self::class,'cleanup']);
        add_action('init',[self::class,'schedule']);
        add_filter('wp_privacy_personal_data_exporters',[self::class,'exporters']);
        add_filter('wp_privacy_personal_data_erasers',[self::class,'erasers']);
    }
    static function menu() { add_submenu_page('indie-empire',__('Empire Privacy Center', 'indie-empire'),__('Privacy Center', 'indie-empire'),'manage_options','ie-privacy',[self::class,'page']); }
    static function policy() {
        if(function_exists('wp_add_privacy_policy_content')) wp_add_privacy_policy_content('Indie Empire',wp_kses_post('<p>Indie Empire stores artist profiles, event information, ticket credentials linked to WooCommerce orders, admission timestamps and staff identifiers. Optional SMTP sends ticket information through your configured provider. Optional YouTube feeds connect to YouTube from the server. Video embeds connect after a visitor clicks; standard mode also loads remote thumbnails. The music player uses browser session storage for playback state. Remote media may connect to its hosting provider. Diagnostic logs may contain order identifiers. Administrators can export personal data using WordPress privacy tools. Ticket and financial records may be retained for admission security, disputes and accounting. Downloaded backups and snapshots may contain sensitive information and must be secured separately. The site operator should specify actual retention periods, providers and legal grounds.</p>'));
    }
    static function exporters($items) { $items['indie-empire']=['exporter_friendly_name'=>'Indie Empire','callback'=>[self::class,'export_data']]; return $items; }
    static function erasers($items) { $items['indie-empire']=['eraser_friendly_name'=>'Indie Empire','callback'=>[self::class,'erase_data']]; return $items; }
    static function orders($email,$page) {
        return wc_get_orders(['type'=>'shop_order','billing_email'=>$email,'limit'=>20,'page'=>max(1,absint($page)),'paginate'=>true,'orderby'=>'ID','order'=>'ASC']);
    }
    static function export_data($email,$page=1) {
        $email=sanitize_email($email); $data=[]; $page=max(1,absint($page));
        if(!is_email($email)) return ['data'=>[],'done'=>true];
        if($page===1 && ($user=get_user_by('email',$email))) {
            $ids=array_map('absint',(array)get_user_meta($user->ID,'_ie_checkin_events',true));
            if($ids) $data[]=['group_id'=>'ie-staff','group_label'=>'Empire staff assignments','item_id'=>'ie-staff-'.$user->ID,'data'=>[['name'=>'Assigned event IDs','value'=>implode(', ',$ids)]]];
        }
        if(!function_exists('wc_get_orders')) return ['data'=>$data,'done'=>true];
        $result=self::orders($email,$page);
        foreach($result->orders as $order) {
            if(strcasecmp($order->get_billing_email(),$email)!==0) continue;
            foreach((array)get_option('ie_mail_log',[]) as $i=>$row) {
                if(!is_array($row)||absint($row['order']??0)!==$order->get_id()) continue;
                $data[]=['group_id'=>'ie-mail','group_label'=>'Empire mail diagnostics','item_id'=>'ie-mail-'.$order->get_id().'-'.$i,'data'=>[['name'=>'Order ID','value'=>(string)$order->get_id()],['name'=>'Time (UTC)','value'=>sanitize_text_field($row['time']??'')],['name'=>'Status','value'=>sanitize_text_field($row['status']??'')],['name'=>'Reason','value'=>sanitize_text_field($row['reason']??'')]]];
            }
            foreach((array)$order->get_meta('_ie_admission_v1') as $i=>$ticket) {
                if(!is_array($ticket)||!is_string($ticket['token']??null)) continue;
                $admission=get_option('ie_admitted_'.hash('sha256',$ticket['token']),[]);
                $data[]=['group_id'=>'ie-tickets','group_label'=>'Empire tickets','item_id'=>'ie-ticket-'.$order->get_id().'-'.$i,'data'=>[['name'=>'Order ID','value'=>(string)$order->get_id()],['name'=>'Event','value'=>sanitize_text_field($ticket['title']??'')],['name'=>'Category','value'=>sanitize_text_field($ticket['category']??'')],['name'=>'Admission time (UTC)','value'=>is_array($admission)?sanitize_text_field($admission['time']??''):'']]];
            }
        }
        return ['data'=>$data,'done'=>$page>=max(1,(int)$result->max_num_pages)];
    }
    static function erase_data($email,$page=1) {
        $email=sanitize_email($email); $page=max(1,absint($page)); $retained=false; $removed=false; $messages=[]; $done=true;
        if(!is_email($email)) return ['items_removed'=>false,'items_retained'=>false,'messages'=>[],'done'=>true];
        if($page===1 && ($user=get_user_by('email',$email)) && get_user_meta($user->ID,'_ie_checkin_events',true)) { $retained=true; $messages[]='Staff assignments and any associated admission audit records are retained to preserve access controls and admission accountability. Review and revoke assignments separately.'; }
        if(function_exists('wc_get_orders')) {
            $result=self::orders($email,$page); $ids=[];
            foreach($result->orders as $order) {
                if(strcasecmp($order->get_billing_email(),$email)!==0) continue;
                $ids[]=$order->get_id(); if($order->get_meta('_ie_admission_v1')) $retained=true;
            }
            $log=(array)get_option('ie_mail_log',[]);
            $keep=array_values(array_filter($log,static fn($row)=>!is_array($row)||!in_array(absint($row['order']??0),$ids,true)));
            if(count($keep)!==count($log)) { $removed=update_option('ie_mail_log',$keep,false); if(!$removed){$retained=true;$messages[]='Diagnostic removal could not be confirmed.';} }
            $done=$page>=max(1,(int)$result->max_num_pages);
        }
        if($retained) $messages[]='Ticket, admission or staff records may be retained for security and operational obligations. WooCommerce handles order personal data separately.';
        if($removed) self::audit('Order-linked diagnostics erased');
        return ['items_removed'=>$removed,'items_retained'=>$retained,'messages'=>$messages,'done'=>$done];
    }
    static function schedule() { if(!wp_next_scheduled('ie_privacy_daily')) wp_schedule_event(time()+HOUR_IN_SECONDS,'daily','ie_privacy_daily'); }
    static function days() { return min(365,absint(get_option(self::RETENTION,0))); }
    static function cleanup() {
        $days=self::days(); if(!$days)return;
        $log=(array)get_option('ie_mail_log',[]); $cut=time()-$days*DAY_IN_SECONDS;
        $keep=array_values(array_filter($log,static function($row)use($cut){$stamp=is_array($row)?strtotime(($row['time']??'').' UTC'):false;return !$stamp||$stamp>=$cut;}));
        if(count($keep)!==count($log)&&update_option('ie_mail_log',$keep,false)) self::audit('Expired mail diagnostics removed');
    }
    static function audit($action) { $log=(array)get_option(self::AUDIT,[]); array_unshift($log,['time'=>gmdate('c'),'action'=>$action]); update_option(self::AUDIT,array_slice($log,0,100),false); }
    static function save() {
        if(!current_user_can('manage_options'))wp_die(esc_html__('Forbidden', 'indie-empire'),'',['response'=>403]);
        if((is_string($_SERVER['REQUEST_METHOD']??null)?sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'])):'')!=='POST')wp_die(esc_html__('POST required', 'indie-empire'),'',['response'=>405]);
        check_admin_referer('ie_privacy_save');
        $days=isset($_POST['days'])&&is_string($_POST['days'])?sanitize_text_field(wp_unslash($_POST['days'])):'';
        if(!ctype_digit($days)||(int)$days>365)wp_die(esc_html__('Invalid retention period', 'indie-empire'));
        update_option(self::RETENTION,(int)$days,false); self::audit('Diagnostic retention settings saved');
        wp_safe_redirect(admin_url('admin.php?page=ie-privacy'));exit;
    }
    static function page() {
        if(!current_user_can('manage_options'))return;
        echo '<div class="wrap"><h1>Empire Privacy Center</h1><p>Manage privacy requests and diagnostic retention. Financial records and admission credentials are not automatically deleted.</p><h2>Personal data requests</h2><p><a class="button" href="'.esc_url(admin_url('export-personal-data.php')).'">Export personal data</a> <a class="button" href="'.esc_url(admin_url('erase-personal-data.php')).'">Erase personal data</a> <a class="button" href="'.esc_url(admin_url('privacy-policy-guide.php')).'">Privacy policy guide</a></p><h2>Diagnostic retention</h2><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="ie_privacy_save">';
        wp_nonce_field('ie_privacy_save'); echo '<label for="ie-privacy-days">Mail diagnostic retention (days)</label> <input id="ie-privacy-days" type="number" name="days" min="0" max="365" required value="'.esc_attr(self::days()).'"><p>0 disables age-based cleanup. Existing 100-entry diagnostic limit remains. Cleanup runs through WordPress Cron.</p>';submit_button();echo '</form><h2>External services and browser storage</h2><p>Configured SMTP providers receive email content and recipient addresses. YouTube feeds may send channel or playlist identifiers from the server; video playback connects visitors to YouTube. The player stores playback state in browser session storage. Review remote media providers separately.</p><h2>Sensitive data</h2><p>Keep downloaded backups and event snapshots private. Review WooCommerce retention settings and staff access separately. Privacy exports omit ticket secrets and staff identifiers belonging to other people.</p><h2>Privacy activity (latest 100)</h2><table class="widefat striped"><thead><tr><th>UTC time</th><th>Operation</th></tr></thead><tbody>';
        foreach((array)get_option(self::AUDIT,[]) as $row)echo '<tr><td>'.esc_html($row['time']??'').'</td><td>'.esc_html($row['action']??'').'</td></tr>';
        echo '</tbody></table></div>';
    }
}
