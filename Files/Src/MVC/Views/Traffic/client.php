<script data-zonely-spa-replay="1" data-zonely-source="TrafficMonitor">
((config)=>{
 if(window.ZonelyTraffic){window.ZonelyTraffic.configure(config);return;}
 let current=null,key='',event='',pending=0;
 const known=new Map();
 const path=()=>{const u=new URL(location.href),p=u.searchParams.get('page');return u.pathname+(p&&/^\d+$/.test(p)&&Number(p)>1?'?page='+Math.min(100000,Number(p)):'');};
 function report(pulse=false){
  if(!window.ZonelyCookieConsent?.hasConsent("local")||location.hash||location.search||!current||document.visibilityState!=='visible'||path()!==current.path)return;
  const sent=current;fetch(sent.endpoint+'?action=track',{method:'POST',credentials:'same-origin',keepalive:true,headers:{'Content-Type':'application/json'},body:JSON.stringify({token:current.token,event,title:current.path,pulse})}).then(r=>{const token=r.headers.get('X-Zonely-Traffic-Token');if(token&&sent===current)sent.token=token;}).catch(()=>{});
 }
 function activate(){
  if(!window.ZonelyCookieConsent?.hasConsent("local"))return;
  const c=known.get(path());if(!c||document.visibilityState!=='visible')return;
  const next=c.path+'|'+c.nonce;if(next===key)return;
  current=c;key=next;event=window.crypto?.randomUUID?crypto.randomUUID():Date.now().toString(36)+'_'+Math.random().toString(36).slice(2);report();
 }
 function schedule(){clearTimeout(pending);pending=setTimeout(activate,30);}
 window.ZonelyTraffic={configure(c){known.set(c.path,c);schedule();}};
 document.addEventListener('DOMContentLoaded',schedule);window.addEventListener('pageshow',schedule);
 document.addEventListener('spa:loaded',schedule);window.addEventListener('popstate',schedule);
 document.addEventListener('visibilitychange',()=>{if(document.visibilityState==='visible'){activate();report(true);}});
 setInterval(()=>report(true),30000);window.ZonelyTraffic.configure(config);
})(<?= json_encode($config,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>);
</script>
