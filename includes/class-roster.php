<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Roster {
 const TYPE='ie_artist';
 const TYPES=['Solo artist','Group','Band','DJ','Producer','Songwriter','Other'];
 const STATUSES=['Active','Inactive','Former'];
 const FIELDS=['genre'=>'Genre','hometown'=>'Hometown','tagline'=>'Tagline','short_bio'=>'Short biography','professional_bio'=>'Professional biography','website'=>'Website','instagram'=>'Instagram URL','facebook'=>'Facebook URL','youtube'=>'YouTube URL','tiktok'=>'TikTok URL','booking_email'=>'Booking email','color'=>'Artist brand color'];
 public static function boot(){
  add_action('init',[self::class,'register']);
  add_filter('wp_insert_post_data',[self::class,'slug'],10,2);
  add_action('add_meta_boxes_'.self::TYPE,[self::class,'boxes']);
  add_action('save_post_'.self::TYPE,[self::class,'save'],10,2);
  add_filter('manage_'.self::TYPE.'_posts_columns',[self::class,'columns']);
  add_action('manage_'.self::TYPE.'_posts_custom_column',[self::class,'column'],10,2);
  add_action('admin_enqueue_scripts',[self::class,'assets']);
 }
 public static function register(){
  register_post_type(self::TYPE,['labels'=>['name'=>__('Empire Roster', 'indie-empire'),'singular_name'=>__('Artist', 'indie-empire'),'menu_name'=>__('Roster', 'indie-empire'),'add_new_item'=>__('Add Artist', 'indie-empire'),'edit_item'=>__('Edit Artist', 'indie-empire'),'all_items'=>__('Roster', 'indie-empire'),'search_items'=>__('Search Artists', 'indie-empire'),'not_found'=>__('No artists found', 'indie-empire')],'public'=>false,'show_ui'=>true,'show_in_menu'=>'indie-empire','show_in_rest'=>false,'publicly_queryable'=>false,'rewrite'=>false,'query_var'=>false,'supports'=>['title','editor','thumbnail','revisions'],'capabilities'=>array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts','create_posts'],'manage_options'),'map_meta_cap'=>false]);
 }
 public static function slug($data,$postarr){if(($data['post_type']??'')!==self::TYPE||!current_user_can('manage_options')||!isset($_POST['ie_artist_nonce'],$_POST['ie_slug'])||!is_string($_POST['ie_artist_nonce'])||!is_string($_POST['ie_slug'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ie_artist_nonce'])),'ie_artist_save'))return $data;$id=absint($postarr['ID']??0);if($id&&!current_user_can('edit_post',$id))return $data;$slug=sanitize_title(wp_unslash($_POST['ie_slug']));if(!$slug)$slug=sanitize_title(wp_unslash($data['post_title']));if($slug)$data['post_name']=wp_unique_post_slug($slug,$id,'publish',self::TYPE,0);return $data;}
 public static function assets(){
  $s=get_current_screen(); if(!$s || $s->post_type!==self::TYPE || $s->base!=='post') return;
  wp_enqueue_media(); wp_enqueue_script('ie-roster',plugins_url('assets/roster.js',INDIE_EMPIRE_FILE),['jquery','wp-i18n'],INDIE_EMPIRE_VERSION,true);wp_set_script_translations('ie-roster','indie-empire',dirname(INDIE_EMPIRE_FILE).'/languages');
 }
 public static function boxes(){
  add_meta_box('ie_artist_details',__('Artist identity & biography', 'indie-empire'),[self::class,'details'],self::TYPE,'normal','high');
  add_meta_box('ie_artist_groups',__('Group memberships', 'indie-empire'),[self::class,'groups'],self::TYPE,'normal');
  add_meta_box('ie_artist_images',__('Artist photography', 'indie-empire'),[self::class,'images'],self::TYPE,'normal');
 }
 private static function val($id,$key){return get_post_meta($id,'_ie_'.$key,true);}
 public static function details($post){
  wp_nonce_field('ie_artist_save','ie_artist_nonce');
  echo '<p>Use the title for the artist name and the main editor for the full biography. Published, non-password-protected artists appear in the public directory.</p><table class="form-table">';
  echo '<tr><th><label for="ie_slug">Profile URL slug</label></th><td><input class="regular-text" id="ie_slug" name="ie_slug" value="'.esc_attr($post->post_name).'"><p class="description">Leave blank to generate from artist name. Changing this slug changes the public URL.</p></td></tr>';
  foreach(['type'=>self::TYPES,'status'=>self::STATUSES] as $key=>$opts){echo '<tr><th><label for="ie_'.esc_attr($key).'">'.esc_html(ucfirst($key)).'</label></th><td><select id="ie_'.esc_attr($key).'" name="ie['.esc_attr($key).']">'; foreach($opts as $opt) echo '<option '.selected(self::val($post->ID,$key)?:$opts[0],$opt,false).'>'.esc_html($opt).'</option>'; echo '</select></td></tr>';}
  foreach(self::FIELDS as $key=>$label){$v=self::val($post->ID,$key); echo '<tr><th><label for="ie_'.esc_attr($key).'">'.esc_html($label).'</label></th><td>'; if(str_ends_with($key,'bio')) echo '<textarea class="large-text" rows="4" id="ie_'.esc_attr($key).'" name="ie['.esc_attr($key).']">'.esc_textarea($v).'</textarea>'; else echo '<input class="regular-text" id="ie_'.esc_attr($key).'" name="ie['.esc_attr($key).']" value="'.esc_attr($v).'" type="'.($key==='booking_email'?'email':'text').'">'; echo '</td></tr>'; } echo '</table>';
 }
 public static function groups($post){
  $ids=array_fill_keys(array_map('intval',(array)self::val($post->ID,'groups')),true);
  // Keep the database-side type filter: fetching every artist and all their metadata would increase memory use on large rosters. No derived index or migration is needed.
  $groups=get_posts([
   'post_type'=>self::TYPE,'post_status'=>['publish','draft','private'],'numberposts'=>-1,'orderby'=>'title','order'=>'ASC',
   'update_post_meta_cache'=>false,'update_post_term_cache'=>false,
   // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Existing authoritative artist type filter; avoids loading unrelated artists and metadata. Benchmark before replacing with a derived index.
   'meta_query'=>[['key'=>'_ie_type','value'=>['Group','Band'],'compare'=>'IN']],
  ]);
  echo '<p>Select existing groups or bands this artist belongs to.</p>';
  $available=false;
  foreach($groups as $g){
   if((int)$g->ID===(int)$post->ID) continue;
   $available=true;
   echo '<label style="display:block"><input type="checkbox" name="ie[groups][]" value="'.esc_attr($g->ID).'" '.checked(isset($ids[(int)$g->ID]),true,false).'> '.esc_html($g->post_title).'</label>';
  }
  if(!$available) echo '<p>No groups or bands available yet.</p>';
 }
 public static function images($post){foreach(['portrait'=>'Portrait','hero'=>'Hero image'] as $key=>$label){$id=(int)self::val($post->ID,$key); echo '<div class="ie-image"><p><strong>'.esc_html($label).'</strong></p><div class="ie-preview">'.wp_get_attachment_image($id,'medium').'</div><input type="hidden" name="ie['.esc_attr($key).']" value="'.esc_attr($id).'"><button type="button" class="button ie-select">Select image</button> <button type="button" class="button ie-remove">Remove</button></div>';}}
 public static function save($id,$post){
  if(wp_is_post_revision($id)||wp_is_post_autosave($id)||!current_user_can('manage_options')||!current_user_can('edit_post',$id)||!isset($_POST['ie_artist_nonce'])||!is_string($_POST['ie_artist_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ie_artist_nonce'])),'ie_artist_save')) return;
  
 // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Roster fields individually validated by type, including URLs, IDs and attachment types.
 $data=isset($_POST['ie'])&&is_array($_POST['ie'])?wp_unslash($_POST['ie']):[];
 
  foreach(self::FIELDS as $key=>$label){$v=isset($data[$key])&&is_string($data[$key])?$data[$key]:''; $v=match($key){'short_bio','professional_bio'=>sanitize_textarea_field($v),'booking_email'=>sanitize_email($v),'color'=>sanitize_hex_color($v)?:'','website','instagram','facebook','youtube','tiktok'=>esc_url_raw($v,['http','https']),default=>sanitize_text_field($v)};update_post_meta($id,'_ie_'.$key,$v);}
  foreach(['type'=>self::TYPES,'status'=>self::STATUSES] as $key=>$opts) update_post_meta($id,'_ie_'.$key,in_array($data[$key]??null,$opts,true)?$data[$key]:$opts[0]);
  $groups=[]; foreach(is_array($data['groups']??null)?$data['groups']:[] as $g){if(!is_scalar($g))continue;$g=absint($g);if($g!==$id&&get_post_type($g)===self::TYPE&&in_array(get_post_status($g),['publish','draft','private'],true)&&in_array(self::val($g,'type'),['Group','Band'],true))$groups[]=$g;} update_post_meta($id,'_ie_groups',array_values(array_unique($groups)));
  foreach(['portrait','hero'] as $key){$a=is_scalar($data[$key]??null)?absint($data[$key]):0;update_post_meta($id,'_ie_'.$key,wp_attachment_is_image($a)?$a:0);}
 }
 public static function columns($cols){$cols['ie_type']='Artist type';$cols['ie_status']='Roster status';$cols['ie_genre']='Genre';return $cols;}
 public static function column($col,$id){if(in_array($col,['ie_type','ie_status','ie_genre'],true))echo esc_html(self::val($id,substr($col,3)));}
}
