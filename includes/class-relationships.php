<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Relationships {
 private static $catalog=[];
 private static $results=[];
 public static function reset(){self::$catalog=[];self::$results=[];}
 public static function boot(){
 foreach(["clean_post_cache","added_post_meta","updated_post_meta","deleted_post_meta","switch_blog"] as $hook)add_action($hook,[self::class,"reset"],10,0);
 add_action('add_meta_boxes_ie_artist',static function(){add_meta_box('ie_relationships',__('Artist relationships — saved records', 'indie-empire'),[self::class,'artist_box'],'ie_artist','normal');});
 add_action('add_meta_boxes_ie_release',static function(){add_meta_box('ie_relationships',__('Linked artists — saved records', 'indie-empire'),[self::class,'release_box'],'ie_release','normal');});
 }
 public static function valid($id,$type,$public=false){return (!$public || !get_post_field('post_password',$id)) && get_post_type($id)===$type && in_array(get_post_status($id),$public?['publish']:['publish','draft','private','pending','future'],true);}
 public static function ids($values){return array_values(array_unique(array_filter(array_map('absint',array_filter((array)$values,'is_scalar')))));}
 public static function release_data($id){$d=get_post_meta($id,'_ie_release',true);return is_array($d)?$d:[];}
 private static function catalog($type,$public){
 $key=$type.':'.(int)$public;
 if(isset(self::$catalog[$key]))return self::$catalog[$key];
 $posts=get_posts(['post_type'=>$type,'post_status'=>$public?['publish']:['publish','draft','private','pending','future'],'numberposts'=>-1,'update_post_meta_cache'=>true,'update_post_term_cache'=>false]);
 return self::$catalog[$key]=array_map(static fn($p)=>(int)$p->ID,$posts);
 }
 public static function artist_data($id,$public=false){
 $key=(int)$id.':'.(int)$public;
 if(isset(self::$results[$key]))return self::$results[$key];
 return self::$results[$key]=self::compute_artist_data($id,$public);
 }
 private static function compute_artist_data($id,$public=false){
 $out=['releases'=>[],'appearances'=>[],'groups'=>[],'members'=>[],'tracks'=>0,'collaborators'=>[]];
 if(!self::valid($id,'ie_artist',$public))return $out;
 $id=(int)$id;$statuses=$public?['publish']:['publish','draft','private','pending','future'];
 foreach(self::ids(get_post_meta($id,'_ie_groups',true)) as $g)if($g!==$id&&self::valid($g,'ie_artist',$public)&&in_array(get_post_meta($g,'_ie_type',true),['Group','Band'],true))$out['groups'][]=$g;
 if(in_array(get_post_meta($id,'_ie_type',true),['Group','Band'],true))foreach(self::catalog('ie_artist',$public) as $a)if(self::valid($a,'ie_artist',$public)&&$a!==$id&&in_array($id,self::ids(get_post_meta($a,'_ie_groups',true)),true))$out['members'][]=$a;
 foreach(self::catalog('ie_release',$public) as $r){
 if($public&&!self::valid($r,'ie_release',true))continue;$d=self::release_data($r);$primary=self::ids($d['artists']??[]);$own=in_array($id,$primary,true);$tracks=(array)($d['tracks']??[]);if($own){$out['releases'][]=$r;$out['tracks']+=count($tracks);}
 foreach($tracks as $i=>$t){if(!is_array($t))continue;$featured=self::ids($t['featured']??[]);$appears=in_array($id,$featured,true);if($appears&&!$own)$out['appearances'][]=['release'=>$r,'index'=>$i,'title'=>$t['title']??''];if($own||$appears)foreach(array_merge($primary,$featured) as $a)if($a!==$id&&self::valid($a,'ie_artist',$public))$out['collaborators'][]=$a;}
 if($own)foreach($primary as $a)if($a!==$id&&self::valid($a,'ie_artist',$public))$out['collaborators'][]=$a;
 }
 $out['collaborators']=array_values(array_unique($out['collaborators']));return $out;
 }
 private static function link($id){$title=get_the_title($id)?:'(Untitled)';$url=get_edit_post_link($id,'raw');return $url?'<a href="'.esc_url($url).'">'.esc_html($title).'</a>':esc_html($title);}
 private static function listing($title,$ids){echo '<h3>'.esc_html($title).' ('.count($ids).')</h3>';if(!$ids){echo '<p>None yet.</p>';return;}echo '<ul>';foreach($ids as $id)echo '<li>'.wp_kses_post(self::link($id)).'</li>';echo '</ul>';}
 public static function artist_box($post){if(!current_user_can('manage_options'))return;$d=self::artist_data($post->ID);echo '<p>Relationships reflect saved records. Draft and private records are included in this admin view; trashed records are excluded.</p><p><strong>Primary releases:</strong> '.count($d['releases']).' | <strong>Primary tracks:</strong> '.intval($d['tracks']).' | <strong>Featured tracks:</strong> '.count($d['appearances']).' | <strong>Unique roster collaborators:</strong> '.count($d['collaborators']).'</p>';self::listing('Discography',$d['releases']);echo '<h3>Featured appearances</h3>';if(!$d['appearances'])echo '<p>None yet.</p>';else{echo '<ul>';foreach($d['appearances'] as $a)echo '<li>'.esc_html($a['title']).' — '.wp_kses_post(self::link($a['release'])).'</li>';echo '</ul>';}self::listing('Groups',$d['groups']);self::listing('Members',$d['members']);self::listing('Collaborators',$d['collaborators']);}
 public static function release_box($post){if(!current_user_can('manage_options'))return;$d=self::release_data($post->ID);$valid=static fn($a)=>self::valid($a,'ie_artist');self::listing('Primary artists',array_filter(self::ids($d['artists']??[]),$valid));foreach((array)($d['tracks']??[]) as $t){if(!is_array($t))continue;self::listing('Featured on '.($t['title']??'Untitled'),array_filter(self::ids($t['featured']??[]),$valid));if(!empty($t['external']))echo '<p>External credits: '.esc_html($t['external']).'</p>';}}
}
