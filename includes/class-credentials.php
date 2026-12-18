<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Credentials {
    const PREFIX='ieenc1:';
    static function key(){
        if(defined('IE_CREDENTIAL_KEY')) { $v=IE_CREDENTIAL_KEY; return is_string($v)&&preg_match('/^[a-fA-F0-9]{64}$/D',$v)?hex2bin($v):null; }
        // Use explicit configuration secrets, never wp_salt() database fallbacks.
        if(!defined('AUTH_KEY')||!defined('SECURE_AUTH_KEY')||!is_string(AUTH_KEY)||!is_string(SECURE_AUTH_KEY)||strlen(AUTH_KEY)<32||strlen(SECURE_AUTH_KEY)<32||AUTH_KEY===SECURE_AUTH_KEY||str_contains(AUTH_KEY,'put your unique phrase here')||str_contains(SECURE_AUTH_KEY,'put your unique phrase here'))return null;
        return hash_hkdf('sha256',AUTH_KEY."\0".SECURE_AUTH_KEY,32,'indie-empire credentials v1');
    }
    static function available(){return function_exists('openssl_encrypt')&&function_exists('openssl_decrypt')&&function_exists('openssl_get_cipher_methods')&&in_array('aes-256-gcm',openssl_get_cipher_methods(),true)&&self::key()!==null;}
    static function aad($kind){return 'indie-empire:v1:'.get_current_blog_id().':'.$kind;}
    static function seal($value,$kind){if($value==='')return '';if(!self::available())return null;try{$iv=random_bytes(12);$tag='';$cipher=openssl_encrypt($value,'aes-256-gcm',self::key(),OPENSSL_RAW_DATA,$iv,$tag,self::aad($kind),16);return $cipher===false||strlen($tag)!==16?null:self::PREFIX.base64_encode($iv.$tag.$cipher);}catch(Throwable $e){return null;}}
    static function open($value,$kind){if(!is_string($value))return null;if(!str_starts_with($value,self::PREFIX))return $value;if(!self::available())return null;$raw=base64_decode(substr($value,strlen(self::PREFIX)),true);if($raw===false||strlen($raw)<29)return null;try{$plain=openssl_decrypt(substr($raw,28),'aes-256-gcm',self::key(),OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16),self::aad($kind));return $plain===false?null:$plain;}catch(Throwable $e){return null;}}
    static function raw($kind){return $kind==='smtp'?(get_option('ie_mail_settings',[])['password']??''):get_option('ie_youtube_key','');}
    static function override($kind){return $kind==='smtp'?'IE_SMTP_PASSWORD':'IE_YOUTUBE_API_KEY';}
    static function get($kind){$c=self::override($kind);if(defined($c))return (string)constant($c);$v=self::raw($kind);if($v==='')return '';if(!is_string($v)||!str_starts_with($v,self::PREFIX))return null;return self::open($v,$kind);}
    static function status($kind){$c=self::override($kind);if(defined($c))return 'Server configuration override';$v=self::raw($kind);if($v==='')return 'Not configured';if(!is_string($v))return 'Invalid stored credential';if(!str_starts_with($v,self::PREFIX))return 'Legacy plaintext — encryption pending';return self::open($v,$kind)===null?'Encrypted — key unavailable or invalid':'Encrypted at rest';}
    static function migrate(){if(!self::available())return;foreach(['smtp','youtube'] as $kind){$v=self::raw($kind);if(!is_string($v)||$v===''||str_starts_with($v,self::PREFIX))continue;$sealed=self::seal($v,$kind);if($sealed===null||self::open($sealed,$kind)!==$v||self::raw($kind)!==$v)continue;if($kind==='smtp'){$s=get_option('ie_mail_settings',[]);if(($s['password']??null)!==$v)continue;$s['password']=$sealed;update_option('ie_mail_settings',$s,false);}else update_option('ie_youtube_key',$sealed,false);}}
    static function notice(){if(!current_user_can('manage_options'))return;foreach(['smtp','youtube'] as $kind){$status=self::status($kind);if(str_contains($status,'pending')||str_contains($status,'unavailable')||str_contains($status,'Invalid'))echo '<div class="notice notice-warning"><p>'.esc_html('Indie Empire '.strtoupper($kind).': '.$status.'. Review integration settings and server encryption configuration.').'</p></div>';}}
}
