<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Setup {
    const OPTION = 'indie_empire_identity';
    const TYPES = ['Independent Record Label','Artist Management Company','Independent Artist','Music Collective','Production Company','Other Music Business'];
    public static function boot() {
        add_action('admin_menu',[self::class,'menu'],20);
        add_action('admin_post_ie_save_identity',[self::class,'save']);
    }
    public static function menu() {
        add_submenu_page('indie-empire',__('Empire Setup', 'indie-empire'),__('Setup & Identity', 'indie-empire'),'manage_options','indie-empire-setup',[self::class,'render']);
    }
    public static function identity() {
        $v = get_option(self::OPTION, []);
        return wp_parse_args(is_array($v)?$v:[],['name'=>get_bloginfo('name'),'type'=>self::TYPES[0],'color'=>'#D71920','email'=>get_option('admin_email'),'complete'=>false]);
    }
    public static function summary() {
        $v=self::identity(); ?>
        <section class="ie-panel"><h2><?php echo $v['complete']?'Your empire':'Build your empire'; ?></h2>
        <?php if($v['complete']): ?><strong><?php echo esc_html($v['name']); ?></strong><p><?php echo esc_html($v['type']); ?> · Setup complete</p><p>Public brand accent: <span class="ie-swatch" style="background:<?php echo esc_attr(sanitize_hex_color($v['color']) ?: '#D71920'); ?>"></span> <?php echo esc_html($v['color']); ?></p><?php else: ?><p>Complete the setup wizard to configure your business identity.</p><?php endif; ?>
        <a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=indie-empire-setup')); ?>"><?php echo $v['complete']?'Edit business identity':'Start setup wizard'; ?></a></section><?php
    }
    public static function save() {
        if((is_string($_SERVER['REQUEST_METHOD']??null)?sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'])):'')!=='POST'||!current_user_can('manage_options')) wp_die(esc_html__('Access denied.', 'indie-empire'), '', ['response'=>403]);
        check_admin_referer('ie_save_identity');
        $field=static function($k){check_admin_referer('ie_save_identity');return isset($_POST[$k]) && is_string($_POST[$k]) ? sanitize_text_field(wp_unslash($_POST[$k])) : '';};
        $name=sanitize_text_field($field('name')); $type=sanitize_text_field($field('type')); $color=sanitize_hex_color($field('color')); $email=sanitize_email($field('email'));
        if(!$name || !in_array($type,self::TYPES,true) || !$color || !is_email($email)) {
            wp_safe_redirect(admin_url('admin.php?page=indie-empire-setup&ie_error=1')); exit;
        }
        $v=self::identity(); $v=array_merge($v,['name'=>$name,'type'=>$type,'color'=>$color,'email'=>$email,'complete'=>true]);
        update_option(self::OPTION,$v,false);
        wp_safe_redirect(admin_url('admin.php?page=indie-empire&ie_saved=1')); exit;
    }
    public static function render() {
        if(!current_user_can('manage_options')) wp_die(esc_html__('Access denied.', 'indie-empire'));
        $v=self::identity(); ?>
        <div class="wrap ie-hq"><header class="ie-header"><div class="ie-brand">INDIE <span>EMPIRE</span></div><p>Your Music. Your Business. Your Empire.</p></header><h1>Setup &amp; Identity</h1>
        <?php /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status notice. */ if(isset($_GET['ie_error'])): ?><div class="notice notice-error"><p>Enter a valid business name, type, color and email. No settings were changed.</p></div><?php endif; ?>
        <form id="ie-setup" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="ie_save_identity"><?php wp_nonce_field('ie_save_identity'); ?>
        <section class="ie-panel ie-step"><h2>1. Business type</h2><p>Choose the type of music business you operate.</p><?php foreach(self::TYPES as $type): ?><label class="ie-choice"><input type="radio" name="type" value="<?php echo esc_attr($type); ?>" <?php checked($v['type'],$type); ?> required> <?php echo esc_html($type); ?></label><?php endforeach; ?></section>
        <section class="ie-panel ie-step"><h2>2. Business identity</h2><label class="ie-choice">Business name <input name="name" type="text" required maxlength="200" value="<?php echo esc_attr($v['name']); ?>"></label><label class="ie-choice">Contact email <input name="email" type="email" required value="<?php echo esc_attr($v['email']); ?>"></label><label class="ie-choice">Public brand accent <input name="color" type="color" value="<?php echo esc_attr(sanitize_hex_color($v['color']) ?: '#D71920'); ?>"></label><p>Empire HQ retains its red and black branding. Your public accent is saved for future templates.</p></section>
        <section class="ie-panel ie-step"><h2>3. Review &amp; finish</h2><p id="ie-review"></p><p>Module preferences can be configured in Empire HQ after setup. Public routes and URL conflict checks arrive with public profiles. This setup does not create pages or change WordPress settings.</p><button type="submit" class="button button-primary">Save &amp; finish</button></section>
        <div id="ie-nav" hidden><button type="button" class="button" id="ie-back">Back</button> <button type="button" class="button button-primary" id="ie-next">Continue</button> <span id="ie-progress" aria-live="polite"></span></div></form></div><?php
    }
}
