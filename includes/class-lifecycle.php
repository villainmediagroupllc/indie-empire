<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Lifecycle {
 static function load_cleanup(){require_once __DIR__.'/class-migration.php';require_once __DIR__.'/class-health.php';}
 static function boot(){self::load_cleanup();add_action('ie_cleanup_expired_stage',[Indie_Empire_Health::class,'cleanup_expired']);add_action('admin_init',[self::class,'recover']);}
 static function recover(){if(get_option(Indie_Empire_Health::STAGES,[])&&!wp_next_scheduled('ie_cleanup_expired_stage'))wp_schedule_single_event(time()+60,'ie_cleanup_expired_stage');}
 static function deactivate(){self::load_cleanup();Indie_Empire_Health::cleanup_all();foreach(['ie_integrity_daily','ie_privacy_daily','ie_cleanup_expired_stage'] as $hook)wp_clear_scheduled_hook($hook);}
 static function uninstall(){self::deactivate();$s=get_option('ie_mail_settings',[]);if(is_array($s)){unset($s['password']);$s['enabled']=0;update_option('ie_mail_settings',$s,false);}else delete_option('ie_mail_settings');foreach(['ie_youtube_key','ie_mail_log','ie_privacy_audit','ie_health_history'] as $key)delete_option($key);$role=get_role('ie_door_staff');if($role)$role->remove_cap('ie_checkin');}
}
