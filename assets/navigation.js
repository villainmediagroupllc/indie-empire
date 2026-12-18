(()=>{
'use strict';
const debug=()=>{try{return sessionStorage.getItem('ie-navigation-debug')==='1';}catch(e){return false;}};
const log=(stage,detail={})=>{if(debug())console.info('[IE Nav Debug] '+stage,JSON.stringify(detail));};
const bottom=document.getElementById('ie-bottom');
log('initialize',{player:!!bottom,hidden:bottom?.hidden,parent:bottom?.parentElement?.tagName,admin:!!document.getElementById('wpadminbar'),elementor:typeof window.elementorFrontendConfig});if(!bottom)return;
const audioProbe=()=>{const detail={};document.dispatchEvent(new CustomEvent('ie-navigation-audio-probe',{detail}));return detail;};
if(debug()){document.addEventListener('click',e=>{const a=e.target instanceof Element?e.target.closest('a[href]'):null;if(a)log('capture',{prevented:e.defaultPrevented,button:e.button,modified:!!(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)});},true);window.addEventListener('pagehide',()=>log('document-unload',audioProbe()));}

let request=null,renderedUrl=location.href;
// Own only entries created by this live document; retain unrelated history state.
const historyOwner=globalThis.crypto?.randomUUID?.()||Math.random().toString(36).slice(2);
const ownedState=()=>({...((history.state&&typeof history.state==='object')?history.state:{}),ie:true,ieOwner:historyOwner});
let traversal=null;
function markEntry(){history.replaceState(ownedState(),'',location.href);if(window.navigation?.updateCurrentEntry)window.navigation.updateCurrentEntry({state:{ieOwner:historyOwner}});}
try{markEntry();}catch(e){log('history-mark-error',{message:e.message});}

const protectedPage=d=>d.body.matches('.woocommerce-cart,.woocommerce-checkout,.woocommerce-account,.wp-admin,.login')||!!d.querySelector('.wc-block-cart,.wc-block-checkout,.woocommerce-checkout,.woocommerce-cart-form,.woocommerce-MyAccount-content');
function safeUrl(u){return u.origin===location.origin&&/^https?:$/.test(u.protocol)&&!u.hash&&!/\/(wp-admin|wp-login(?:\.php)?|wp-json)(?:\/|$)/i.test(u.pathname)&&![...u.searchParams.keys()].some(k=>['action','preview','_wpnonce','add-to-cart','wc-ajax','rest_route','ie_checkin','elementor-preview','key','token','order','order_id','pay_for_order','download_file','logout','redirect_to'].includes(k))&&!/\.(pdf|zip|mp3|wav|jpg|png|webp|xml|json)$/i.test(u.pathname);}

// Preserve initialized core/navigation regions; never import their runtime markup.
const navigationRegion=el=>el.matches('nav.wp-block-navigation[data-wp-interactive="core/navigation"]');
const directive=el=>[...el.attributes].some(a=>/^data-wp-/i.test(a.name));
function interactiveLink(a){
 if(a.closest('[data-elementor-open-lightbox],.woocommerce,#wpadminbar,[data-wp-router-region],[role="button"],button,[aria-expanded]'))return 'protected-interactive-link';
 const nav=a.closest('nav.wp-block-navigation[data-wp-interactive="core/navigation"]');
 if(directive(a))return 'wordpress-action-link';
 for(let n=a.parentElement;n;n=n.parentElement){
  if(nav&&nav.contains(n)){if(n.hasAttribute('data-wp-interactive')&&n!==nav)return 'wordpress-interactive-link';if([...n.attributes].some(x=>/^data-wp-on(?:--|-async--)/i.test(x.name)&&!(['data-wp-on--keydown','data-wp-on--focusout'].includes(x.name)&&n.matches('.wp-block-navigation__responsive-container'))))return 'wordpress-action-link';continue;}
  if(directive(n))return 'wordpress-action-link';
 }
 return '';
}
const navSelector='nav.wp-block-navigation[data-wp-interactive="core/navigation"]';
function menuKey(nav){return JSON.stringify([...nav.querySelectorAll('a[href]')].map(a=>[a.getAttribute('href'),a.textContent.trim(),a.getAttribute('target'),a.getAttribute('rel')]));}
function mainRegion(d){const nodes=[...d.querySelectorAll('main,[role="main"]')];if(nodes.length!==1||nodes[0].querySelector(navSelector)){log('shell-main-rejected',{count:nodes.length,bodyChildren:[...d.body.children].map(x=>[x.tagName,x.id,x.className]).slice(0,40)});throw Error('navigation-shell');}return nodes[0];}
function shellKey(d,main){const clone=d.body.cloneNode(true);const original=[...d.body.querySelectorAll('*')],copy=[...clone.querySelectorAll('*')];copy[original.indexOf(main)].replaceWith(d.createElement('ie-main-placeholder'));for(const nav of clone.querySelectorAll(navSelector)){const marker=d.createElement('ie-nav-placeholder');marker.textContent=menuKey(nav);nav.replaceWith(marker);}for(const n of [...clone.childNodes])if(retained(n))n.remove();for(const a of clone.querySelectorAll('a[rel=home]'))a.removeAttribute('aria-current');return clone.innerHTML;}
function updateMenus(current,destination){current.forEach((nav,i)=>{const links=[...nav.querySelectorAll('a[href]')],next=[...destination[i].querySelectorAll('a[href]')];links.forEach((a,j)=>{const b=next[j];for(const attr of ['aria-current']){if(b.hasAttribute(attr))a.setAttribute(attr,b.getAttribute(attr));else a.removeAttribute(attr);}for(const cls of ['current-menu-item','current-menu-ancestor','current-menu-parent','current_page_item','current_page_ancestor']){a.classList.toggle(cls,b.classList.contains(cls));if(a.parentElement?.tagName==='LI'&&b.parentElement?.tagName==='LI')a.parentElement.classList.toggle(cls,b.parentElement.classList.contains(cls));}});});}
const unsafe='form,iframe,object,embed,[data-wp-router-region],.woocommerce,.wc-block-cart,.wc-block-checkout,[data-elementor-type],.elementor-widget';
// Only server-rendered Indie Empire library widgets, not arbitrary builder content.
const libraryWidget=x=>x.matches('div.elementor-widget.elementor-widget-ie_library[data-widget_type="ie_library.default"][data-element_type="widget"]');
const libraryWrapper=x=>x.matches('div.elementor[data-elementor-type="wp-page"]')&&!!x.querySelector('.elementor-widget')&&[...x.querySelectorAll('.elementor-widget,[data-widget_type]')].every(libraryWidget)&&!x.querySelector('[data-elementor-type]');
const supportedBuilderNode=x=>libraryWidget(x)&&!!x.closest('div.elementor[data-elementor-type="wp-page"]')&&libraryWrapper(x.closest('div.elementor[data-elementor-type="wp-page"]'))||libraryWrapper(x);
const coreBlockStyle=x=>{if(x.tagName!=='LINK'||x.parentElement?.tagName!=='HEAD'||x.id!=='wp-block-library-css'||x.rel!=='stylesheet'||![...x.attributes].every(a=>['id','href','rel','media','type'].includes(a.name)))return false;try{const u=new URL(x.getAttribute('href'),location.href);return u.origin===location.origin&&/\/wp-includes\/css\/dist\/block-library\/style(?:\.min)?\.css$/.test(u.pathname);}catch{return false;}};
// Allow only attribute-free SVG styles containing simple class-based hex fill/stroke rules.
// Keep these styles in the existing asset signature comparison (no stylesheet policy bypass).
const safeSvgStyle=x=>x.localName==='style'&&x.namespaceURI==='http://www.w3.org/2000/svg'&&x.parentElement?.localName==='svg'&&x.parentElement.namespaceURI===x.namespaceURI&&x.attributes.length===0&&x.children.length===0&&/^\s*(?:\.[a-zA-Z_][a-zA-Z0-9_-]*\s*\{\s*(?:(?:fill|stroke)\s*:\s*#(?:[0-9a-fA-F]{8}|[0-9a-fA-F]{6}|[0-9a-fA-F]{4}|[0-9a-fA-F]{3})\s*;\s*)*(?:fill|stroke)\s*:\s*#(?:[0-9a-fA-F]{8}|[0-9a-fA-F]{6}|[0-9a-fA-F]{4}|[0-9a-fA-F]{3})\s*;?\s*\}\s*)+$/.test(x.textContent);
const emoji=x=>x.tagName==='SCRIPT'&&x.hasAttribute('src')&&[...x.attributes].every(a=>['src','defer'].includes(a.name))&&(()=>{try{const u=new URL(x.getAttribute('src'),location.href);return u.origin===location.origin&&/\/wp-includes\/js\/wp-emoji-release\.min\.js$/.test(u.pathname)&&!x.textContent.trim();}catch(e){return false;}})();
const movableStyle=x=>{if(x.parentElement?.tagName!=='HEAD')return false;if(x.tagName==='STYLE')return x.id==='wp-block-paragraph-inline-css'&&[...x.attributes].every(a=>a.name==='id');if(x.tagName!=='LINK'||x.id!=='ie-public-css'||x.rel!=='stylesheet')return false;try{const u=new URL(x.getAttribute('href'),location.href);return u.origin===location.origin&&/\/indie-empire\/assets\/public\.css$/.test(u.pathname)&&[...x.attributes].every(a=>['id','rel','href','media','type'].includes(a.name));}catch{return false;}};
const postContentStyle=x=>x.tagName==='STYLE'&&x.parentElement?.tagName==='HEAD'&&x.id==='wp-block-post-content-inline-css'&&[...x.attributes].every(a=>a.name==='id')&&/^\s*\.wp-block-post-content\{display:flow-root\}\s*(?:\/\*# sourceURL=[^*]*\*\/\s*)?$/.test(x.textContent);
// Server-rendered IE library pages need no Elementor runtime to play music.
// Treat configuration as inert JSON, never evaluate or inject fetched scripts.
function builderConfig(x){if(x.id!=='elementor-frontend-js-before'||x.hasAttribute('src')||![...x.attributes].every(a=>['id','type'].includes(a.name)))return false;const m=x.textContent.match(/^\s*var elementorFrontendConfig\s*=\s*(\{[\s\S]*\});\s*(?:\/\/# sourceURL=elementor-frontend-js-before)?\s*$/);if(!m)return false;try{const c=JSON.parse(m[1]);return c.environmentMode?.edit===false&&c.environmentMode?.wpPreview===false;}catch{return false;}}
const passiveBuilder=d=>[...d.querySelectorAll('[data-elementor-type],.elementor-widget,.elementor,[data-elementor-id]')].every(supportedBuilderNode)&&[...d.scripts].filter(x=>!x.src&&/elementorFrontendConfig/.test(x.textContent)).every(builderConfig);
const builderScriptPaths={'elementor-webpack-runtime-js':'/elementor/assets/js/webpack.runtime.min.js','elementor-frontend-modules-js':'/elementor/assets/js/frontend-modules.min.js','elementor-frontend-js':'/elementor/assets/js/frontend.min.js','jquery-ui-core-js':'/wp-includes/js/jquery/ui/core.min.js'};
function passiveScript(x){if(x.tagName!=='SCRIPT'||!passiveBuilder(x.ownerDocument))return false;if(builderConfig(x))return true;if(!x.id&&x.hasAttribute('src')&&!x.textContent.trim()&&[...x.attributes].every(a=>['src','charset','data-webpack','type','async','defer'].includes(a.name))){try{const u=new URL(x.getAttribute('src'),location.href);if(u.origin===location.origin&&/\/elementor\/assets\/js\/(?:chunks\/)?background-(?:slideshow|video)\.min\.js$/.test(u.pathname))return true;}catch{}}if(x.id==='jquery-ui-core-js-before')return !x.hasAttribute('src')&&[...x.attributes].every(a=>['id','type'].includes(a.name))&&(!x.hasAttribute('type')||['text/javascript','application/javascript'].includes(x.getAttribute('type')))&&/^\s*jQuery\.uiBackCompat\s*=\s*true\s*;[ \t]*(?:\r?\n[ \t]*\/\/# sourceURL=jquery-ui-core-js-before)?\s*$/.test(x.textContent)&&x.ownerDocument.querySelectorAll('[id="jquery-ui-core-js-before"]').length===1&&x.ownerDocument.querySelectorAll('[id="jquery-ui-core-js"]').length===1&&passiveScript(x.ownerDocument.getElementById('jquery-ui-core-js'));const path=builderScriptPaths[x.id];if(!path||!x.hasAttribute('src')||x.textContent.trim()||![...x.attributes].every(a=>['id','src','type','defer','async'].includes(a.name)))return false;try{const u=new URL(x.getAttribute('src'),location.href);return u.origin===location.origin&&u.pathname.endsWith(path);}catch{return false;}}
function builderStyle(x){if(x.parentElement?.tagName!=='HEAD'||!passiveBuilder(x.ownerDocument))return false;if(x.tagName==='STYLE')return x.id==='elementor-frontend-inline-css'&&[...x.attributes].every(a=>a.name==='id')&&!/@import|url\s*\(/i.test(x.textContent);if(x.tagName!=='LINK'||x.rel!=='stylesheet'||![...x.attributes].every(a=>['id','href','rel','media','type'].includes(a.name)))return false;try{const u=new URL(x.getAttribute('href'),location.href);if(u.protocol!=='https:'&&u.protocol!=='http:')return false;if(/^elementor-gf-(roboto|robotoslab)-css$/.test(x.id))return u.origin==='https://fonts.googleapis.com'&&u.pathname==='/css';if(u.origin!==location.origin)return false;if(x.id==='elementor-frontend-css')return u.pathname.endsWith('/elementor/assets/css/frontend.min.css');return /^(elementor-post-\d+|base-(desktop|mobile)|local-\d+-frontend-(desktop|mobile))-css$/.test(x.id)&&/\/uploads\/elementor\/css\/[^/]+\.css$/.test(u.pathname);}catch{return false;}}
const managedStyle=x=>coreBlockStyle(x)||builderStyle(x)||postContentStyle(x)||movableStyle(x)||x.tagName==='STYLE'&&['HEAD','BODY'].includes(x.parentElement?.tagName)&&[...x.attributes].every(a=>a.name==='id')&&/^(global-styles|core-block-supports|block-style-variation-styles|wp-block-quote|wp-block-library|wp-emoji-styles)-inline-css$/.test(x.id);
const styleSelector='link[rel=stylesheet],style';
// DOMParser exposes NOSCRIPT fallback CSS that a scripting-enabled page does not activate.
const activeStyles=d=>[...d.querySelectorAll(styleSelector)].filter(x=>!x.closest('noscript'));
// App Loader return URLs can vary across public pages. Keep all other config
// fields (including nonces) in the signature; never execute fetched code.
// Region validation separately rejects unsupported interactive widgets before comparison.
// Do not depend on live Elementor runtime markup for this inert JSON comparison.
function appLoaderKey(x, diagnostic=false){
 if(x.tagName!=='SCRIPT'||x.id!=='elementor-app-loader-js-before'||x.hasAttribute('src')||![...x.attributes].every(a=>['id','type'].includes(a.name))||x.hasAttribute('type')&&!['text/javascript','application/javascript'].includes(x.getAttribute('type')))return null;
 const d=x.ownerDocument;if(!d.body.classList.contains('logged-in')||d.querySelectorAll('[id="elementor-app-loader-js-before"]').length!==1||d.querySelectorAll('[id="elementor-app-loader-js"]').length!==1)return null;
 const loader=d.getElementById('elementor-app-loader-js');try{const u=new URL(loader.getAttribute('src'),location.href);if(loader.tagName!=='SCRIPT'||u.origin!==location.origin||!u.pathname.endsWith('/elementor/assets/js/app-loader.min.js'))return null;}catch{return null;}
 const m=x.textContent.match(/^\s*var elementorAppConfig\s*=\s*(\{[\s\S]*\});\s*(?:\/\/# sourceURL=elementor-app-loader-js-before)?\s*$/);if(!m)return null;
 try{const c=JSON.parse(m[1]);if(!c||Array.isArray(c)||typeof c.return_url!=='string')return null;const u=new URL(c.return_url,location.href);if(!safeUrl(u)||u.username||u.password)return null;c.return_url='[public-return-url]';return diagnostic?c:JSON.stringify(c);}catch{return null;}
}
const assetKey=x=>[...x.attributes].map(a=>[a.name,a.value]).sort().concat([['text',appLoaderKey(x)??x.textContent]]);
const fixedStyles=d=>activeStyles(d).filter(x=>!managedStyle(x));
const signature=(d,selector)=>JSON.stringify((selector===styleSelector?activeStyles(d):[...d.querySelectorAll(selector)]).filter(x=>!emoji(x)&&!managedStyle(x)&&!(selector==='script'&&passiveScript(x))).map(assetKey));
function styleDiff(left,right){
 const a=fixedStyles(left),b=fixedStyles(right),keys=x=>x.map(n=>JSON.stringify(assetKey(n))),ak=keys(a),bk=keys(b);
 const describe=(n,i)=>({index:i,id:n.id,tag:n.tagName,parent:n.parentElement?.tagName,href:n.getAttribute('href'),length:n.textContent.length});
 const unmatched=(nodes,from,to)=>{const remaining=to.slice();return nodes.flatMap((n,i)=>{const j=remaining.indexOf(from[i]);if(j<0)return [describe(n,i)];remaining.splice(j,1);return [];});};
 const removed=unmatched(a,ak,bk),added=unmatched(b,bk,ak);let first=0;while(first<Math.min(ak.length,bk.length)&&ak[first]===bk[first])first++;
 return {currentCount:a.length,destinationCount:b.length,removed,added,orderOnly:!removed.length&&!added.length,firstMismatch:first,currentAtMismatch:a[first]?describe(a[first],first):null,destinationAtMismatch:b[first]?describe(b[first],first):null,ignoredNoscript:{current:left.querySelectorAll('noscript style,noscript link[rel=stylesheet]').length,destination:right.querySelectorAll('noscript style,noscript link[rel=stylesheet]').length}};
}
const retained=n=>n.nodeType===1&&n.matches('script,style,link[rel=stylesheet],#ie-bottom');
function region(d,main=null){
 const player=d.getElementById('ie-bottom');
 if(!player||player.parentElement!==d.body||d.querySelectorAll('#ie-bottom').length!==1)throw Error('player-placement');
 if(d.querySelector('#wpadminbar'))throw Error('admin-session');
 const nodes=main?[main]:[...d.body.childNodes].filter(n=>!retained(n));
 if(!nodes.some(n=>n.nodeType===1))throw Error('content-missing');
 for(const n of nodes){if(n.nodeType!==1)continue;const blocked=[n,...n.querySelectorAll(unsafe+',script,style,link,base,meta')].find(el=>el.matches(unsafe+',script,style,link,base,meta')&&!safeSvgStyle(el)&&!(el.matches('[data-elementor-type],.elementor-widget')&&supportedBuilderNode(el)&&!el.matches('form,iframe,object,embed,[data-wp-router-region],.woocommerce,.wc-block-cart,.wc-block-checkout')));if(blocked){log('region-rejected',{reason:'protected-content',tag:blocked.localName,id:blocked.id||'',namespace:blocked.namespaceURI,parent:blocked.parentElement?.localName,regionTag:n.localName,regionId:n.id||''});throw Error('interactive-page');}
 for(const el of [n,...n.querySelectorAll('*')]){if(el.hasAttribute('data-wp-interactive')){log('region-rejected',{reason:navigationRegion(el)?'navigation-runtime-required':'wordpress-interactive-region'});throw Error('interactive-page');}if([...el.attributes].some(a=>/^data-wp-/i.test(a.name)&&a.name!=='data-wp-interactive')){log('region-rejected',{reason:'wordpress-directive'});throw Error('interactive-page');}}
 if([n,...n.querySelectorAll('*')].some(el=>[...el.attributes].some(a=>/^on/i.test(a.name))))throw Error('interactive-page');}
 return nodes;
}
function fallback(reason,url,push){console.info('[Indie Empire] Navigation fallback: '+reason);document.dispatchEvent(new CustomEvent('ie-navigation-fallback',{detail:{reason}}));if(push)location.assign(url);else location.replace(url);}
async function navigate(url,push=true){
 log('fetch-start',audioProbe());if(request)request.abort();const controller=new AbortController();request=controller;
 try{
 const r=await fetch(url,{credentials:'same-origin',signal:controller.signal,cache:'no-store'});
 log('response',{status:r.status,redirected:r.redirected,html:!!r.headers.get('content-type')?.includes('text/html')});if(!r.ok||!r.headers.get('content-type')?.includes('text/html'))throw Error('response');
 const dest=new URL(r.url);if(!safeUrl(dest))throw Error('destination');
 const doc=new DOMParser().parseFromString(await r.text(),'text/html');if(controller.signal.aborted)return;
 if(protectedPage(document)||protectedPage(doc))throw Error('protected-page');
 if(doc.querySelector('base')||document.querySelector('base'))throw Error('base-url');
 const menus=[...document.querySelectorAll(navSelector)],nextMenus=[...doc.querySelectorAll(navSelector)];let main=null,nextMain=null;if(menus.length||nextMenus.length){if(menus.length!==nextMenus.length||menus.some((n,i)=>menuKey(n)!==menuKey(nextMenus[i]))){log('shell-menu-rejected',{current:menus.length,destination:nextMenus.length,currentMain:[...document.querySelectorAll('main,[role=main]')].map(x=>[x.tagName,x.className]),destinationMain:[...doc.querySelectorAll('main,[role=main]')].map(x=>[x.tagName,x.className]),currentBody:[...document.body.children].map(x=>[x.tagName,x.id,x.className]),destinationBody:[...doc.body.children].map(x=>[x.tagName,x.id,x.className])});throw Error('navigation-shell');}main=mainRegion(document);nextMain=mainRegion(doc);if(shellKey(document,main)!==shellKey(doc,nextMain)){const x=shellKey(document,main),y=shellKey(doc,nextMain);let i=0;while(i<Math.min(x.length,y.length)&&x[i]===y[i])i++;log('shell-structure-rejected',{offset:i,currentLength:x.length,destinationLength:y.length,currentMain:main.className,destinationMain:nextMain.className,currentBody:[...document.body.children].map(x=>[x.tagName,x.id,x.className]),destinationBody:[...doc.body.children].map(x=>[x.tagName,x.id,x.className])});throw Error('navigation-shell');}}log('validate-current');const a=region(document,main);log('validate-destination');const b=region(doc,nextMain);log('regions-accepted',{current:a.length,destination:b.length});
 // These two core styles may change order, but not identity or contents.
 for(const id of ['wp-block-library-inline-css','wp-emoji-styles-inline-css','wp-block-paragraph-inline-css','ie-public-css']){
  const left=[...document.querySelectorAll('[id]')].filter(x=>x.id===id),right=[...doc.querySelectorAll('[id]')].filter(x=>x.id===id);
  if(left.length!==right.length||left.length>1||left.some((x,i)=>!managedStyle(x)||!managedStyle(right[i])||x.parentElement.tagName!==right[i].parentElement.tagName||x.textContent!==right[i].textContent||JSON.stringify([...x.attributes].map(a=>[a.name,a.value]).sort())!==JSON.stringify([...right[i].attributes].map(a=>[a.name,a.value]).sort()))){log('style-core-mismatch',{id});throw Error('styles');}
 }
 for(const d of [document,doc]){const nodes=[...d.querySelectorAll('[id="wp-block-post-content-inline-css"]')];if(nodes.length>1||nodes.some(x=>!postContentStyle(x))){log('style-core-mismatch',{id:'wp-block-post-content-inline-css'});throw Error('styles');}}
 log('asset-comparison',{currentScripts:document.scripts.length,destinationScripts:doc.scripts.length,currentStyles:activeStyles(document).length,destinationStyles:activeStyles(doc).length,scriptsMatch:signature(doc,'script')===signature(document,'script'),stylesMatch:signature(doc,'link[rel=stylesheet],style')===signature(document,'link[rel=stylesheet],style')});
 if(signature(doc,'script')!==signature(document,'script')){
 const list=d=>[...d.scripts].filter(x=>!emoji(x)&&!passiveScript(x));
 const left=list(document),right=list(doc),keys=a=>a.map(x=>JSON.stringify(assetKey(x))),lk=keys(left),rk=keys(right);
 // Report only unmatched identities, never inline contents, nonce values or URL query strings.
 const describe=(x,i)=>{let path='';try{if(x.hasAttribute('src'))path=new URL(x.getAttribute('src'),location.href).pathname;}catch{}return {index:i,id:x.id,path,length:x.textContent.length};};
 const unmatched=(nodes,from,to)=>{const remaining=to.slice();return nodes.flatMap((x,i)=>{const j=remaining.indexOf(from[i]);if(j<0)return [describe(x,i)];remaining.splice(j,1);return [];});};
 const removed=unmatched(left,lk,rk),added=unmatched(right,rk,lk);let first=0;while(first<Math.min(lk.length,rk.length)&&lk[first]===rk[first])first++;
 log('script-diff',{currentCount:left.length,destinationCount:right.length,removedCount:removed.length,addedCount:added.length,orderOnly:!removed.length&&!added.length,firstMismatch:first,currentAtMismatch:left[first]?describe(left[first],first):null,destinationAtMismatch:right[first]?describe(right[first],first):null});
 removed.forEach(x=>log('script-removed',x));added.forEach(x=>log('script-added',x));
 const l=document.getElementById('elementor-app-loader-js-before'),r=doc.getElementById('elementor-app-loader-js-before');
 if(l&&r){const a=appLoaderKey(l,true),b=appLoaderKey(r,true);const fields=[];if(a&&b){for(const k of new Set([...Object.keys(a),...Object.keys(b)])){if(JSON.stringify(a[k])!==JSON.stringify(b[k]))fields.push(/^[a-zA-Z_][a-zA-Z0-9_]{0,63}$/.test(k)?k:'[other]');}}log('app-loader-diff',{currentValidated:!!a,destinationValidated:!!b,changedFields:fields});}
 if(signature(doc,styleSelector)!==signature(document,styleSelector)){const diff=styleDiff(document,doc);log('style-diff-summary',{currentCount:diff.currentCount,destinationCount:diff.destinationCount,removed:diff.removed.map(x=>({id:x.id,tag:x.tag,length:x.length})),added:diff.added.map(x=>({id:x.id,tag:x.tag,length:x.length}))});}throw Error('scripts');
 }
 if(signature(doc,'link[rel=stylesheet],style')!==signature(document,'link[rel=stylesheet],style')){log('style-rejected',styleDiff(document,doc));throw Error('styles');}
 if(signature(doc,'head meta[http-equiv],head meta[name=robots]')!==signature(document,'head meta[http-equiv],head meta[name=robots]'))throw Error('head-policy');
 if(doc.documentElement.lang!==document.documentElement.lang||doc.documentElement.dir!==document.documentElement.dir)throw Error('document-language');
 const oldStyles=activeStyles(document).filter(managedStyle),newStyles=activeStyles(doc).filter(managedStyle);if(new Set(newStyles.map(x=>x.id)).size!==newStyles.length||new Set(oldStyles.map(x=>x.id)).size!==oldStyles.length)throw Error('styles');
 const fragment=document.createDocumentFragment();b.forEach(n=>fragment.append(document.importNode(n,true)));
 const before=audioProbe();log('before-replacement',before);document.dispatchEvent(new CustomEvent('ie-navigation-before'));
 if(main){main.replaceWith(fragment);updateMenus(menus,nextMenus);const home=[...document.querySelectorAll('a[rel=home]')],nextHome=[...doc.querySelectorAll('a[rel=home]')];home.forEach((a,i)=>{const b=nextHome[i];if(b?.hasAttribute('aria-current'))a.setAttribute('aria-current',b.getAttribute('aria-current'));else a.removeAttribute('aria-current');});}else{a.forEach(n=>n.remove());document.body.insertBefore(fragment,bottom);}
 // Match unchanged stylesheet anchors by validated signature order, then insert
 // managed styles before the next unchanged anchor in their original container.
 for(const x of oldStyles)if(!movableStyle(x))x.remove();
 const fixedCurrent=fixedStyles(document);
 const fixedNext=fixedStyles(doc);
 for(const x of newStyles){
  const parent=x.parentElement.tagName==='HEAD'?document.head:document.body;
  const n=movableStyle(x)?oldStyles.find(y=>y.id===x.id):(builderStyle(x)||coreBlockStyle(x))?document.importNode(x,true):document.createElement('style');if(!movableStyle(x)&&!builderStyle(x)&&!coreBlockStyle(x)){n.id=x.id;n.textContent=x.textContent;}
  const siblings=[...x.parentElement.children];
  const following=siblings.slice(siblings.indexOf(x)+1).find(y=>fixedNext.includes(y));
  const anchor=following?fixedCurrent[fixedNext.indexOf(following)]:null;
  parent.insertBefore(n,anchor?.parentElement===parent?anchor:null);
 }

 document.title=doc.title;document.body.className=doc.body.className; if(!bottom.hidden)document.body.classList.add('ie-has-bottom');
 if(push){history.pushState(ownedState(),'',dest.href);markEntry();}else if(dest.href!==location.href){history.replaceState(ownedState(),'',dest.href);markEntry();}
 renderedUrl=dest.href;window.scrollTo(0,0);
 const focus=document.querySelector('main,[role=main],h1');if(focus){if(!focus.hasAttribute('tabindex'))focus.setAttribute('tabindex','-1');focus.focus({preventScroll:true});}
 if(!main&&document.getElementById('vmg-nav-js')){const toggle=document.querySelector('.vmg-toggle'),menu=document.getElementById('vmg-navigation');if(toggle&&menu){const mq=matchMedia('(max-width:800px)');let open=false;const sync=()=>{menu.hidden=mq.matches&&!open;toggle.setAttribute('aria-expanded',String(mq.matches&&open));};toggle.addEventListener('click',()=>{open=!open;sync();});menu.addEventListener('keydown',e=>{if(e.key==='Escape'&&mq.matches){open=false;sync();toggle.focus();}});if(window.ieVmgMenuCleanup)window.ieVmgMenuCleanup();const change=()=>{open=false;sync();};mq.addEventListener('change',change);window.ieVmgMenuCleanup=()=>mq.removeEventListener('change',change);sync();}}document.dispatchEvent(new CustomEvent('ie-navigation-complete'));console.info('[Indie Empire] Continuous navigation complete');const after=audioProbe();log('complete',{before,after,sameEngine:!!before.engine&&before.engine===after.engine,samePlayer:bottom===document.getElementById('ie-bottom')});
 }catch(e){if(!controller.signal.aborted)(log('fallback',{reason:['response','destination','protected-page','base-url','player-placement','admin-session','content-missing','interactive-page','scripts','styles','head-policy','document-language','navigation-shell'].includes(e.message)?e.message:'unexpected-error'}),fallback(e.message,url,push));}finally{if(request===controller)request=null;}
}
document.addEventListener('click',e=>{const skip=reason=>log('click-excluded',{reason});if(bottom.hidden)return skip('player-hidden');if(e.defaultPrevented)return skip('already-prevented');if(e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return skip('modified-click');const a=e.target instanceof Element?e.target.closest('a[href]'):null;if(!a)return skip('not-link');const blocked=interactiveLink(a);if(blocked)return skip(blocked);log('link-policy',{ordinaryNavigation:true});if(a.hasAttribute('data-no-ie-nav')||a.target&&a.target!=='_self'||a.hasAttribute('download'))return skip('link-opt-out');const u=new URL(a.href);if(!safeUrl(u))return skip('url-policy');if(u.href===location.href)return skip('same-url');if(protectedPage(document))return skip('protected-page');e.preventDefault();log('click-accepted');navigate(u.href);});
// Chromium Navigation API: intercept only traversals to entries owned by this
// document. Other entries and protected routes retain native browser behavior.
if(window.navigation?.addEventListener)window.navigation.addEventListener('navigate',e=>{
 if(e.navigationType!=='traverse'||!e.canIntercept||bottom.hidden||protectedPage(document))return;
 const target=new URL(e.destination.url);
 if(!safeUrl(target)||e.destination.getState()?.ieOwner!==historyOwner)return;
 const ticket={url:target.href};
 try{e.intercept({scroll:'manual',focusReset:'manual',handler:async()=>{
  try{if(target.href!==renderedUrl)await navigate(target.href,false);}
  finally{if(traversal===ticket)traversal=null;}
 }});traversal=ticket;log('history-intercept',{sameDocument:e.destination.sameDocument});
 e.signal.addEventListener('abort',()=>{if(traversal===ticket){traversal=null;if(request)request.abort();}},{once:true});
 }catch(err){log('history-intercept-error',{message:err.message});}
});
window.addEventListener('popstate',e=>{
 log('history-pop',{owned:e.state?.ieOwner===historyOwner,intercepted:traversal?.url===location.href});
 if(traversal?.url===location.href)return;
 if(location.href===renderedUrl){if(request)request.abort();return;}
 if(!bottom.hidden&&safeUrl(new URL(location.href))&&!protectedPage(document))navigate(location.href,false);else location.reload();
});
})();
