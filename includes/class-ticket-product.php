<?php
if (!defined('ABSPATH')) exit;
final class Indie_Empire_Ticket_Product {
 static function boot(){add_action('wp',[self::class,'setup']);}
 static function context(){
  if(!Indie_Empire_Tickets::ready()||!function_exists('is_product')||!is_product())return null;
  $pid=get_queried_object_id();if(!$pid||post_password_required($pid)||get_post_status($pid)!=='publish')return null;
  $p=wc_get_product($pid);if(!$p||!$p->is_type('simple'))return null;
  $id=(int)$p->get_meta('_ie_ticket_event');
  if(!$id||!Indie_Empire_Live::visible($id)||!in_array($pid,array_map('intval',(array)get_post_meta($id,'_ie_ticket_products',true)),true))return null;
  $s=Indie_Empire_Live_Design::settings($id);if($s['ticket_layout']==='native')return null;
  return [$p,$id,$s];
 }
 static function setup(){
  if(!self::context())return;
  add_action('wp_enqueue_scripts',[self::class,'assets']);
  add_filter('body_class',[self::class,'body']);
  add_action('woocommerce_before_single_product_summary',[self::class,'render'],1);

 }
 static function body($classes){$classes[]='ie-ticket-product-view';return $classes;}
 static function assets(){wp_enqueue_style('ie-ticket-product',plugins_url('assets/ticket-product.css',INDIE_EMPIRE_FILE),[],INDIE_EMPIRE_VERSION);}
 static function label($label){$c=self::context();return $c?($c[2]['purchase_label']?:'Get tickets'):$label;}
 static function render(){
  $c=self::context();if(!$c)return;[$p,$id,$s]=$c;global $product;if(!$product||$product->get_id()!==$p->get_id())return;$d=Indie_Empire_Live::data($id);
  remove_action('woocommerce_before_single_product_summary','woocommerce_show_product_sale_flash',10);
  remove_action('woocommerce_before_single_product_summary','woocommerce_show_product_images',20);
  foreach(['woocommerce_template_single_title'=>5,'woocommerce_template_single_rating'=>10,'woocommerce_template_single_price'=>10,'woocommerce_template_single_excerpt'=>20,'woocommerce_template_single_add_to_cart'=>30,'woocommerce_template_single_meta'=>40,'woocommerce_template_single_sharing'=>50] as $callback=>$priority)remove_action('woocommerce_single_product_summary',$callback,$priority);
  remove_action('woocommerce_after_single_product_summary','woocommerce_output_product_data_tabs',10);
  remove_action('woocommerce_after_single_product_summary','woocommerce_upsell_display',15);
  remove_action('woocommerce_after_single_product_summary','woocommerce_output_related_products',20);
  $style=Indie_Empire_Live_Design::vars($id);$style.='--iet-width:'.($s['ticket_layout']==='wide'?'100%':'1100px').';';
  echo '<section class="ie-ticket-product" style="'.esc_attr($style).'"><a class="iet-back" href="'.esc_url(Indie_Empire_Live::url($id)).'">&larr; Back to event details</a><div class="iet-grid"><div class="iet-art">';
  $image=get_post_thumbnail_id($id)?:$p->get_image_id();if($image)echo wp_kses_post(wp_get_attachment_image($image,'large',false,['class'=>'iet-flyer']));
  echo '</div><div class="iet-info"><p class="iet-kicker">'.esc_html($d['kind']??'Live event').'</p><h1>'.esc_html(get_the_title($id)).'</h1>';
  if($s['ticket_details']!=='hide'){
   echo '<div class="iet-details">';foreach(['start'=>'Starts','end'=>'Ends','doors'=>'Doors open'] as $k=>$label){$v=Indie_Empire_Live::date_label($d,$k);if($v)echo '<p><strong>'.esc_html($label).':</strong> '.esc_html($v).'</p>';}
   foreach(['venue','address','city','region','postal','country','age','organizer','instructions'] as $k)if(!empty($d[$k]))echo '<p>'.esc_html($d[$k]).'</p>';
   if(!empty($d['directions']))echo '<p><a href="'.esc_url($d['directions'],['http','https']).'">Get directions</a></p>';echo '</div>';
  }
  echo '<div class="iet-purchase"><h2>'.esc_html($p->get_name()).'</h2><div class="iet-price">'.wp_kses_post($p->get_price_html()).'</div>';
  $available=$p->is_purchasable()&&$p->is_in_stock();echo '<p class="iet-status">'.esc_html($available?'Tickets available':'Tickets currently unavailable').'</p>';
  if($available){if($s['ticket_inventory']==='show'&&$p->managing_stock())echo '<p>'.esc_html(sprintf('%d remaining',max(0,(int)$p->get_stock_quantity()))).'</p>';add_filter('woocommerce_product_single_add_to_cart_text',[self::class,'label']);woocommerce_template_single_add_to_cart();remove_filter('woocommerce_product_single_add_to_cart_text',[self::class,'label']);}
  echo '</div>';if($p->get_short_description())echo '<div class="iet-description">'.wp_kses_post(wpautop($p->get_short_description())).'</div>';
  if($s['ticket_meta']==='show'){echo '<div class="iet-meta">';woocommerce_template_single_meta();echo '</div>';}
  echo '</div></div>';
  if($s['about']!=='hide'&&get_post_field('post_content',$id))echo '<section class="iet-about"><h2>About the event</h2>'.wp_kses_post(wpautop(get_post_field('post_content',$id))).'</section>';
  if($s['ticket_digital']!=='hide')echo '<section class="iet-digital"><h2>Your digital ticket</h2><div><span>Email delivery</span><span>Printable PDF</span><span>QR admission</span></div></section>';
  echo '</section>';
 }
}
