<?php
if (!defined('ABSPATH')) exit;
trait Indie_Empire_Widget_Title_Typography {
 protected function ie_title_controls(){
  $this->start_controls_section('ie_title_style',['label'=>'Title Typography','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
  $this->add_group_control(\Elementor\Group_Control_Typography::get_type(),['name'=>'ie_title_typography','selector'=>'{{WRAPPER}} .ie-integration h1, {{WRAPPER}} .ie-integration h2, {{WRAPPER}} .ie-integration h3, {{WRAPPER}} .ie-public .ie-tile h3, {{WRAPPER}} .ie-player h3, {{WRAPPER}} .ie-flow-title, {{WRAPPER}} .ie-yt-items>article>h3, {{WRAPPER}} .ie-event-copy h3, {{WRAPPER}} .ie-event-page h1, {{WRAPPER}} .iew-cal-nav strong, {{WRAPPER}} .iew-cal-cell a, {{WRAPPER}} .ie-hero-copy h2']);
  $this->end_controls_section();
 }
}
class Indie_Empire_Integration_Widget extends \Elementor\Widget_Base {
 use Indie_Empire_Widget_Title_Typography;
 protected $kind="roster";
 
 public function get_name(){return 'ie_'.$this->kind;}
 public function get_title(){return Indie_Empire_Integrations::ITEMS[$this->kind];}
 public function get_icon(){return ['roster'=>'eicon-posts-grid','artist'=>'eicon-person','library'=>'eicon-posts-grid','player'=>'eicon-play','carousel'=>'eicon-slider-push','featured_artists'=>'eicon-star','gallery'=>'eicon-gallery-grid','epk_link'=>'eicon-document-file','latest_releases'=>'eicon-posts-ticker','youtube_featured'=>'eicon-video-camera','youtube_grid'=>'eicon-gallery-grid','youtube_carousel'=>'eicon-slider-push','youtube_showcase'=>'eicon-video-camera'] [$this->kind] ?? 'eicon-image-bold';}
 public function get_categories(){return ['indie-empire'];}
 protected function register_controls(){$this->start_controls_section('ie_options',['label'=>'Content']);foreach(Indie_Empire_Integrations::fields($this->kind) as $k=>$f){$c=['label'=>$f[0],'type'=>\Elementor\Controls_Manager::TEXT,'default'=>$f[1]];if($this->kind==='carousel'){if(in_array($k,['fullwidth','autoplay','hover','shadow','titles','artists','play','arrows','dots'],true))$c=array_merge($c,['type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes']);elseif($k==='visible')$c=array_merge($c,['type'=>\Elementor\Controls_Manager::SELECT,'options'=>['3'=>'3','5'=>'5','7'=>'7']]);elseif($k==='type')$c=array_merge($c,['type'=>\Elementor\Controls_Manager::SELECT,'options'=>[''=>'All','Single'=>'Single','Album'=>'Album','EP'=>'EP','Mixtape'=>'Mixtape']]);elseif($k==='navcolor')$c['type']=\Elementor\Controls_Manager::COLOR;elseif(in_array($k,['size','gap','scale','radius','speed','opacity','navsize','limit'],true))$c['type']=\Elementor\Controls_Manager::NUMBER;} if($this->kind==='youtube_carousel'&&$k==='fullwidth')$c=array_merge($c,['type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes']); if($k==='artist'||($k==='id'&&in_array($this->kind,['artist','epk_link'],true))){$c['label']='Artist';$c['type']=\Elementor\Controls_Manager::SELECT2;$c['options']=Indie_Empire_Integrations::artist_options($k==='artist');$c['multiple']=false;}$this->add_control($k,$c);}if($this->kind==='epk_link')$this->add_control('epk_alignment',['label'=>'Button alignment','type'=>\Elementor\Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'default'=>'left','selectors'=>['{{WRAPPER}} .ie-epk-link-wrap'=>'text-align: {{VALUE}};']]);$this->end_controls_section();$this->ie_title_controls();}
 protected function render(){$html=Indie_Empire_Integrations::render($this->kind,$this->get_settings_for_display());if($this->kind==='epk_link'){if($html===''){if(\Elementor\Plugin::$instance->editor->is_edit_mode())echo '<p>Select an artist with a published EPK. Current artist requires an artist context.</p>';return;}echo '<div class="ie-epk-link-wrap">'.$html.'</div>';return;}echo $html;} // phpcs:ignore WordPress.Security.EscapeOutput -- Internal shortcode renderer returns HTML with contextual escaping; preserve widget controls and media.
}

class Indie_Empire_Widget_roster extends Indie_Empire_Integration_Widget {protected $kind="roster";}
class Indie_Empire_Widget_artist extends Indie_Empire_Integration_Widget {protected $kind="artist";}
class Indie_Empire_Widget_library extends Indie_Empire_Integration_Widget {protected $kind="library";}
class Indie_Empire_Widget_player extends Indie_Empire_Integration_Widget {protected $kind="player";}
class Indie_Empire_Widget_carousel extends Indie_Empire_Integration_Widget {protected $kind="carousel";}
class Indie_Empire_Widget_featured_artists extends Indie_Empire_Integration_Widget {protected $kind="featured_artists";}
class Indie_Empire_Widget_gallery extends Indie_Empire_Integration_Widget {protected $kind="gallery";}
class Indie_Empire_Widget_epk_directory extends Indie_Empire_Integration_Widget {protected $kind="epk_directory";}
class Indie_Empire_Widget_epk_link extends Indie_Empire_Integration_Widget {protected $kind="epk_link";}
class Indie_Empire_Widget_latest_releases extends Indie_Empire_Integration_Widget {protected $kind="latest_releases";}
class Indie_Empire_Widget_youtube_featured extends Indie_Empire_Integration_Widget {protected $kind="youtube_featured";}
class Indie_Empire_Widget_youtube_grid extends Indie_Empire_Integration_Widget {protected $kind="youtube_grid";}
class Indie_Empire_Widget_youtube_carousel extends Indie_Empire_Integration_Widget {protected $kind="youtube_carousel";}
class Indie_Empire_Widget_youtube_showcase extends Indie_Empire_Integration_Widget {protected $kind="youtube_showcase";}
class Indie_Empire_Widget_hero extends \Elementor\Widget_Base {
 use Indie_Empire_Widget_Title_Typography;
 public function get_name(){return 'ie_hero';}
 public function get_title(){return 'Empire Hero';}
 public function get_icon(){return 'eicon-image-bold';}
 public function get_categories(){return ['indie-empire'];}
 protected function register_controls(){
  $this->start_controls_section('hero_content',['label'=>'Hero Banner']);
  foreach(['desktop'=>'Desktop image','tablet'=>'Tablet image (optional)','mobile'=>'Mobile image (optional)'] as $k=>$label)$this->add_control($k,['label'=>$label,'type'=>\Elementor\Controls_Manager::MEDIA]);
  $this->add_control('alt',['label'=>'Image alternative text','type'=>\Elementor\Controls_Manager::TEXT]);
  $this->add_control('image_link',['label'=>'Image link (when no buttons)','type'=>\Elementor\Controls_Manager::URL]);
  foreach(['heading'=>'Heading','subheading'=>'Subheading','description'=>'Description','primary'=>'Primary button text','secondary'=>'Secondary button text'] as $k=>$label)$this->add_control($k,['label'=>$label,'type'=>\Elementor\Controls_Manager::TEXT]);
  foreach(['primary','secondary'] as $k)$this->add_control($k.'_url',['label'=>ucfirst($k).' button URL','type'=>\Elementor\Controls_Manager::URL]);
  $this->end_controls_section();
  $this->start_controls_section('hero_style',['label'=>'Banner Layout','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
  $this->add_control('fullwidth',['label'=>'Full browser width','type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
  $this->add_control('height_mode',['label'=>'Height mode','type'=>\Elementor\Controls_Manager::SELECT,'options'=>['auto'=>'Automatic','custom'=>'Custom'],'default'=>'auto']);
  $this->add_responsive_control('height',['label'=>'Custom height (px)','type'=>\Elementor\Controls_Manager::NUMBER,'min'=>80,'max'=>1600,'default'=>500,'condition'=>['height_mode'=>'custom'],'selectors'=>['{{WRAPPER}} .ie-hero-custom .ie-hero-picture'=>'--ie-hero-height: {{VALUE}}px;']]);
  foreach(['fit'=>['Image fit',['contain'=>'Contain','cover'=>'Cover'],'contain','object-fit'],'position'=>['Image position',['center'=>'Center','top'=>'Top','bottom'=>'Bottom','left'=>'Left','right'=>'Right'],'center','object-position']] as $k=>$v)$this->add_control($k,['label'=>$v[0],'type'=>\Elementor\Controls_Manager::SELECT,'options'=>$v[1],'default'=>$v[2],'selectors'=>['{{WRAPPER}} .ie-hero-picture img'=>$v[3].': {{VALUE}};']]);
  $this->add_control('radius',['label'=>'Corner radius','type'=>\Elementor\Controls_Manager::NUMBER,'min'=>0,'max'=>100,'default'=>0,'selectors'=>['{{WRAPPER}} .ie-hero'=>'border-radius: {{VALUE}}px;']]);
  $this->add_control('overlay',['label'=>'Overlay color','type'=>\Elementor\Controls_Manager::COLOR,'default'=>'#000000','selectors'=>['{{WRAPPER}} .ie-hero-overlay'=>'background-color: {{VALUE}};']]);
  $this->add_control('opacity',['label'=>'Overlay opacity (%)','type'=>\Elementor\Controls_Manager::NUMBER,'min'=>0,'max'=>100,'default'=>0]);
  $this->add_control('align',['label'=>'Text alignment','type'=>\Elementor\Controls_Manager::SELECT,'options'=>['left'=>'Left','center'=>'Center','right'=>'Right'],'default'=>'center','selectors'=>['{{WRAPPER}} .ie-hero-copy'=>'text-align: {{VALUE}};']]);
  $this->add_control('vertical',['label'=>'Vertical alignment','type'=>\Elementor\Controls_Manager::SELECT,'options'=>['flex-start'=>'Top','center'=>'Middle','flex-end'=>'Bottom'],'default'=>'center','selectors'=>['{{WRAPPER}} .ie-hero-copy'=>'justify-content: {{VALUE}};']]);
  $this->end_controls_section();
  $this->ie_title_controls();
 }
 protected function render(){
  $s=$this->get_settings_for_display();
  $url=static function($key)use($s){$m=$s[$key]??[];return (!empty($m['id'])?wp_get_attachment_image_url(absint($m['id']),'full'):false)?:($m['url']??'');};
  $desktop=$url('desktop');if(!esc_url($desktop)){if(\Elementor\Plugin::$instance->editor->is_edit_mode())echo '<p>Select a desktop hero image.</p>';return;}
  $tablet=$url('tablet');$mobile=$url('mobile');$alt=$s['alt']??'';if($alt===''&&!empty($s['desktop']['id']))$alt=get_post_meta(absint($s['desktop']['id']),'_wp_attachment_image_alt',true);
  $buttons=[];foreach(['primary','secondary'] as $k){$u=esc_url($s[$k.'_url']['url']??'');if($u&&!empty($s[$k]))$buttons[]='<a class="ie-hero-button ie-hero-'.$k.'" href="'.$u.'">'.esc_html($s[$k]).'</a>';}
  $copy='';foreach(['subheading'=>'p','heading'=>'h2','description'=>'p'] as $k=>$tag)if(!empty($s[$k]))$copy.='<'.$tag.'>'.esc_html($s[$k]).'</'.$tag.'>';
  $link=(!$buttons)?esc_url($s['image_link']['url']??''):'';
  echo '<div class="ie-hero ie-hero-banner'.(($s['height_mode']??'auto')==='custom'?' ie-hero-custom':'').(($s['fullwidth']??'')==='yes'?' ie-hero-wide':'').'">';
  if($link)echo '<a class="ie-hero-image-link" href="'.esc_url($link).'" aria-label="'.esc_attr($alt?:'Explore banner').'">';
  echo '<picture class="ie-hero-picture">';if($mobile)echo '<source media="(max-width: 767px)" srcset="'.esc_url($mobile).'">';if($tablet)echo '<source media="(max-width: 1024px)" srcset="'.esc_url($tablet).'">';
  echo '<img src="'.esc_url($desktop).'" alt="'.esc_attr($alt).'" decoding="async"></picture>';if($link)echo '</a>';
  echo '<div class="ie-hero-overlay" aria-hidden="true" style="opacity:'.esc_attr(max(0,min(100,(float)($s['opacity']??0)))/100).'"></div>';
  if($copy||$buttons)echo '<div class="ie-hero-copy">'.wp_kses_post($copy).($buttons?'<div class="ie-hero-buttons">'.wp_kses_post(implode(' ',$buttons)).'</div>':'').'</div>';
  echo '</div>';
 }
}

class Indie_Empire_Widget_events extends \Elementor\Widget_Base {
 use Indie_Empire_Widget_Title_Typography;
 public function get_name(){return 'ie_events';}
 public function get_title(){return 'Empire Events';}
 public function get_icon(){return 'eicon-calendar';}
 public function get_categories(){return ['indie-empire'];}
 protected function register_controls(){
  $this->start_controls_section('events_content',['label'=>'Events']);
  $this->add_control('period',['label'=>'Show events','type'=>\Elementor\Controls_Manager::SELECT,'options'=>['upcoming'=>'Upcoming','past'=>'Past','all'=>'All'],'default'=>'upcoming']);
  $this->add_control('kind',['label'=>'Event category','type'=>\Elementor\Controls_Manager::SELECT,'options'=>[''=>'All']+array_combine(Indie_Empire_Live::KINDS,Indie_Empire_Live::KINDS),'default'=>'']);
  $this->add_control('featured',['label'=>'Featured only','type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes']);
  $this->add_control('limit',['label'=>'Maximum events','type'=>\Elementor\Controls_Manager::NUMBER,'min'=>1,'max'=>50,'default'=>6]);
  foreach(['flyer'=>'Show flyer','description'=>'Show description','venue'=>'Show venue','tickets'=>'Show ticket link'] as $k=>$label)$this->add_control($k,['label'=>$label,'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
  $this->end_controls_section();
  $this->start_controls_section('events_style',['label'=>'Event cards','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
  $this->add_responsive_control('columns',['label'=>'Columns','type'=>\Elementor\Controls_Manager::NUMBER,'min'=>1,'max'=>6,'default'=>3,'tablet_default'=>2,'mobile_default'=>1,'selectors'=>['{{WRAPPER}} .ie-events-grid'=>'grid-template-columns:repeat({{VALUE}},minmax(0,1fr));']]);
  foreach(['gap'=>['Gap','gap','.ie-events-grid',20],'radius'=>['Corner radius','border-radius','.ie-event-card',4],'padding'=>['Content padding','padding','.ie-event-copy',16]] as $k=>$v)$this->add_control($k,['label'=>$v[0],'type'=>\Elementor\Controls_Manager::NUMBER,'min'=>0,'max'=>80,'default'=>$v[3],'selectors'=>['{{WRAPPER}} '.$v[2]=>$v[1].':{{VALUE}}px;']]);
  foreach(['background'=>['Card background','background-color','.ie-event-card','#171717'],'text_color'=>['Text color','color','.ie-event-card','#ffffff'],'accent'=>['Accent color','color','.ie-event-date','#ff4545'],'button_color'=>['Button background','background-color','.ie-event-ticket','#d71920'],'button_text'=>['Button text color','color','.ie-event-ticket','#ffffff']] as $k=>$v)$this->add_control($k,['label'=>$v[0],'type'=>\Elementor\Controls_Manager::COLOR,'default'=>$v[3],'selectors'=>['{{WRAPPER}} '.$v[2]=>$v[1].':{{VALUE}};']]);
  $this->end_controls_section();
  $this->ie_title_controls();
 }
 protected function render(){
  if(!Indie_Empire_Modules::is_enabled('Live'))return;
  $s=$this->get_settings_for_display();$now=time();$rows=[];
  foreach(get_posts(['post_type'=>'ie_event','post_status'=>'publish','has_password'=>false,'numberposts'=>-1,'no_found_rows'=>true]) as $p){
   if($p->post_password!=='')continue;$d=Indie_Empire_Live::data($p->ID);$start=(int)($d['start_utc']??0);if(!$start)continue;$end=(int)($d['end_utc']??0)?:$start;
   if(($s['period']??'upcoming')==='upcoming'&&$end<$now)continue;if(($s['period']??'')==='past'&&$end>=$now)continue;
   if(!empty($s['kind'])&&($d['kind']??'')!==$s['kind'])continue;if(($s['featured']??'')==='yes'&&empty($d['featured']))continue;$rows[]=[$p,$d,$start];
  }
  usort($rows,static fn($a,$b)=>(($s['period']??'')==='past'?-1:1)*($a[2]<=>$b[2]));
  if(!$rows){echo '<p class="ie-events-empty">No events to display.</p>';return;}
  echo '<div class="ie-events-grid">';foreach(array_slice($rows,0,max(1,min(50,(int)($s['limit']??6)))) as [$p,$d,$start]){
   try{$tz=new DateTimeZone($d['timezone']??wp_timezone_string());}catch(Throwable $e){$tz=wp_timezone();}
   echo '<article class="ie-event-card">';if(($s['flyer']??'yes')==='yes'&&has_post_thumbnail($p->ID))echo '<a href="'.esc_url(Indie_Empire_Live::url($p->ID)).'">'.get_the_post_thumbnail($p->ID,'large',['class'=>'ie-event-flyer','loading'=>'lazy']).'</a>';
   echo '<div class="ie-event-copy"><p class="ie-event-date">'.esc_html(wp_date('D, M j, Y · g:i A T',$start,$tz)).'</p><h3><a href="'.esc_url(Indie_Empire_Live::url($p->ID)).'">'.esc_html($p->post_title).'</a></h3>';
   $state=$d['state']??'Scheduled';if($state!=='Scheduled')echo '<p class="ie-event-status">'.esc_html($state).'</p>';
   if(($s['venue']??'yes')==='yes'){ $venue=implode(' · ',array_filter([$d['venue']??'',implode(', ',array_filter([$d['city']??'',$d['region']??'']))]));if($venue)echo '<p>'.esc_html($venue).'</p>'; }
   if(!empty($d['admission']))echo '<p>'.esc_html($d['admission']).'</p>';if(($s['description']??'yes')==='yes')echo '<p>'.esc_html(wp_trim_words(wp_strip_all_tags(strip_shortcodes($p->post_content)),35)).'</p>';
   if(($s['tickets']??'yes')==='yes'&&$state==='Scheduled'&&((int)($d['end_utc']??0)?:$start)>= $now&&($d['ticket_mode']??'')==='External ticketing'&&!empty($d['ticket_url']))echo '<a class="ie-event-ticket" href="'.esc_url($d['ticket_url']).'">Get tickets</a>';
   echo '<p><a class="ie-event-details-link" href="'.esc_url(Indie_Empire_Live::url($p->ID)).'">Event details</a></p></div></article>';
  }echo '</div>';
 }
}
class Indie_Empire_Expanded_Event_Widget extends \Elementor\Widget_Base {
 use Indie_Empire_Widget_Title_Typography;
 protected $event_kind="event_calendar";
 public function get_name(){return 'ie_'.$this->event_kind;}
 public function get_title(){return Indie_Empire_Event_Widgets::ITEMS[$this->event_kind];}
 public function get_icon(){return ['event_calendar'=>'eicon-calendar','event_carousel'=>'eicon-slider-push','featured_event'=>'eicon-star','upcoming_events'=>'eicon-clock','past_events'=>'eicon-history','event_details'=>'eicon-document-file','artist_events'=>'eicon-person'] [$this->event_kind] ?? 'eicon-image-bold';}
 public function get_categories(){return ['indie-empire'];}
 protected function register_controls(){ $fields=Indie_Empire_Event_Widgets::fields($this->event_kind);$styles=['columns','tablet','mobile','gap','radius','padding','background','text_color','accent','button_color','button_text','font_size','inherit_design'];foreach([false,true] as $style){$this->start_controls_section($style?'iew_style':'iew_content',['label'=>$style?'Appearance':'Events','tab'=>$style?\Elementor\Controls_Manager::TAB_STYLE:\Elementor\Controls_Manager::TAB_CONTENT]);foreach($fields as $k=>$f){if(in_array($k,$styles,true)!==$style)continue;$c=['label'=>$f[0],'type'=>\Elementor\Controls_Manager::TEXT,'default'=>$f[1]];if(in_array($k,['featured','flyer','description','venue','tickets','fullwidth','inherit_design'],true))$c+=['return_value'=>'yes'];if(isset($c['return_value']))$c['type']=\Elementor\Controls_Manager::SWITCHER;if(str_starts_with($f[1],'#'))$c['type']=\Elementor\Controls_Manager::COLOR;if(in_array($k,['id','artist','limit','columns','tablet','mobile','gap','radius','padding','font_size'],true))$c['type']=\Elementor\Controls_Manager::NUMBER;if($k==='artist'){$c['label']='Artist';$c['type']=\Elementor\Controls_Manager::SELECT2;$c['options']=Indie_Empire_Integrations::artist_options(true);$c['multiple']=false;}if($k==='id'){$c['label']='Select Event';$c['type']=\Elementor\Controls_Manager::SELECT;$c['options']=Indie_Empire_Event_Widgets::event_options($this->event_kind);}if(in_array($k,['kind','state','period'],true)){$opts=$k==='kind'?Indie_Empire_Live::KINDS:($k==='state'?Indie_Empire_Live::STATES:['upcoming','past','all']);$c['type']=\Elementor\Controls_Manager::SELECT;$c['options']=($k==='period'?[]:[''=>'All'])+array_combine($opts,$opts);}$this->add_control($k,$c);}$this->end_controls_section();}$this->ie_title_controls();}
 protected function render(){echo Indie_Empire_Event_Widgets::render($this->event_kind,$this->get_settings_for_display());} // phpcs:ignore WordPress.Security.EscapeOutput -- Internal event widget renderer returns HTML with contextual escaping; preserve calendar and ticket controls.
}

class Indie_Empire_Expanded_event_calendar extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="event_calendar";}
class Indie_Empire_Expanded_event_carousel extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="event_carousel";}
class Indie_Empire_Expanded_featured_event extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="featured_event";}
class Indie_Empire_Expanded_upcoming_events extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="upcoming_events";}
class Indie_Empire_Expanded_past_events extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="past_events";}
class Indie_Empire_Expanded_event_details extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="event_details";}
class Indie_Empire_Expanded_artist_events extends Indie_Empire_Expanded_Event_Widget {protected $event_kind="artist_events";}
