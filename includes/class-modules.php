<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Modules {
    const OPTION = 'indie_empire_modules';
    const AVAILABLE = ['Roster','Music','Player','Press','Media','Design','Live','Tools'];
    const CORE = ['Roster','Music'];
    const DEFAULTS = ['Roster','Music','Player','Press','Media','Design','Tools'];
    const DEPENDENCIES = ['Player'=>['Music'],'Press'=>['Roster','Media'],'Store'=>['Music'],'Insights'=>['Music'],'Booking'=>['Roster'],'Live'=>['Roster'],'Links'=>['Roster'],'Connect'=>['Roster'],'Access'=>['Roster'],'SEO'=>['Roster','Music']];
    public static function initialize() { add_option(self::OPTION,self::DEFAULTS,'',false); }
    public static function normalize($input) {
        $selected = array_unique(array_merge(self::CORE,array_intersect(Indie_Empire_Core::modules(),is_array($input)?array_filter($input,'is_string'):[])));
        do { $before=count($selected); foreach(self::DEPENDENCIES as $module=>$deps) { if(in_array($module,$selected,true)) $selected=array_unique(array_merge($selected,$deps)); } } while(count($selected)>$before);
        return array_values(array_intersect(Indie_Empire_Core::modules(),$selected));
    }
    public static function enabled() { return self::normalize(get_option(self::OPTION,self::DEFAULTS)); }
    public static function is_enabled($module) { return in_array($module,self::enabled(),true); }
    public static function boot() {
        add_action('admin_menu',[self::class,'menu'],30);
        add_action('admin_post_ie_save_modules',[self::class,'save']);
    }
    public static function menu() { add_submenu_page('indie-empire',__('Empire Modules', 'indie-empire'),__('Modules', 'indie-empire'),'manage_options','indie-empire-modules',[self::class,'render']); }
    public static function save() {
        if((is_string($_SERVER['REQUEST_METHOD']??null)?sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'])):'')!=='POST'||!current_user_can('manage_options')) wp_die(esc_html__('Access denied.', 'indie-empire'),'',['response'=>403]);
        check_admin_referer('ie_save_modules');
        
 $input=isset($_POST['modules']) && is_array($_POST['modules']) ? map_deep(wp_unslash($_POST['modules']), 'sanitize_text_field') : [];
 
        $requested=array_values(array_intersect(self::AVAILABLE,array_filter($input,'is_string')));
        $requested=array_merge($requested,array_diff(self::enabled(),self::AVAILABLE));
        $selected=self::normalize($requested);
        update_option(self::OPTION,$selected,false);
        $extra=array_diff($selected,$requested,self::CORE);
        wp_safe_redirect(admin_url('admin.php?page=indie-empire-modules&ie_saved=1'.($extra?'&ie_dependencies=1':''))); exit;
    }
    public static function render() {
        if(!current_user_can('manage_options')) wp_die(esc_html__('Access denied.', 'indie-empire'));
        $selected=self::enabled(); ?>
        <div class="wrap ie-hq"><header class="ie-header"><div class="ie-brand">INDIE <span>EMPIRE</span></div><p>Your Music. Your Business. Your Empire.</p></header>
        <h1>Empire Module Manager</h1><p><?php echo esc_html((string)count(array_intersect($selected,self::AVAILABLE))); ?> of 8 available modules selected. Empire HQ is always available. Live includes events and optional WooCommerce ticketing.</p>
        <?php /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status notices. */ if(isset($_GET['ie_saved'])): ?><div class="notice notice-success"><p style="color:#222">Module preferences saved. <?php if(isset($_GET['ie_dependencies'])) echo 'Required dependencies were automatically selected.'; ?></p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="ie_save_modules"><?php wp_nonce_field('ie_save_modules'); ?>
        <div class="ie-modules"><?php foreach(self::AVAILABLE as $module): $core=in_array($module,self::CORE,true); $on=in_array($module,$selected,true); ?>
        <div><label><input type="checkbox" name="modules[]" value="<?php echo esc_attr($module); ?>" <?php checked($on); disabled($core); ?>> Empire <?php echo esc_html($module); ?></label><small><?php echo $core?'Required core module':($on?'Selected':'Not selected'); ?> · <?php echo "Implemented"; ?></small><?php if(isset(self::DEPENDENCIES[$module])): ?><small>Requires: <?php echo esc_html(implode(', ',self::DEPENDENCIES[$module])); ?></small><?php endif; ?></div>
        <?php endforeach; ?></div><p>Required modules cannot be disabled. If a selected module requires another module, its dependency will be selected automatically on save. No records are deleted.</p><button class="button button-primary" type="submit">Save module preferences</button></form></div><?php
    }
}
