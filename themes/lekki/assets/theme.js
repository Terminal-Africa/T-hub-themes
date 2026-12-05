document.documentElement.classList.replace('no-js','js');
const nav=document.getElementById('forma-navigation'),toggle=document.querySelector('.forma-nav-toggle');
if(nav&&toggle){
 const header=nav.closest('.forma-site-header');
 const desktop=()=>!header.classList.contains('forma-compact-navigation')&&matchMedia('(hover:hover)').matches;
 const set=(li,open)=>{li.classList.toggle('open',open);li.querySelector(':scope > .submenu-toggle')?.setAttribute('aria-expanded',String(open));};
 const close=()=>{nav.classList.remove('open');toggle.setAttribute('aria-expanded','false');nav.querySelectorAll('li.open').forEach(li=>set(li,false));};
 toggle.addEventListener('click', () => {
  const open = !nav.classList.contains('open');
  close();
  if (open) {
   nav.classList.add('open');
   toggle.setAttribute('aria-expanded', 'true');
   nav.querySelector('a[href]')?.focus();
  }
 });
 nav.querySelectorAll('li').forEach((li,i)=>{
  const sub=li.querySelector(':scope > ul');if(!sub)return;
  sub.id='forma-submenu-'+i;
  const button=document.createElement('button');button.type='button';button.className='submenu-toggle';button.textContent='⌄';
  button.setAttribute('aria-label',li.querySelector('a').textContent.trim()+' — '+(window.formaNavigation?.submenu||'Submenu'));
  button.setAttribute('aria-controls',sub.id);button.setAttribute('aria-expanded','false');li.insertBefore(button,sub);
  button.addEventListener('click',()=>set(li,!li.classList.contains('open')));
  li.addEventListener('pointerenter',()=>{if(desktop())set(li,true);});
  li.addEventListener('pointerleave',()=>{if(desktop()&&!li.contains(document.activeElement))set(li,false);});
  li.addEventListener('focusout', event => {
   if (event.relatedTarget && !li.contains(event.relatedTarget)) {
    set(li, false);
   }
  });
 });
 document.addEventListener('keydown',e=>{if(e.key!=='Escape')return;const owner=document.activeElement.closest?.('li.open');if(owner){e.preventDefault();set(owner,false);owner.querySelector(':scope > .submenu-toggle')?.focus();}else if(nav.classList.contains('open')){e.preventDefault();close();toggle.focus();}});
 document.addEventListener('click',e=>{if(!nav.contains(e.target)&&!toggle.contains(e.target))close();});
 function updateViewport(){
  const viewport=window.visualViewport;
  const height=viewport?viewport.height:innerHeight;
  const compact=innerWidth<=800||height<=600;
  if(header.classList.contains('forma-compact-navigation')!==compact){close();header.classList.toggle('forma-compact-navigation',compact);}
  const top=Math.max(0,header.getBoundingClientRect().bottom);
  nav.style.setProperty('--forma-menu-top',top+'px');
  nav.style.setProperty('--forma-menu-height',Math.max(0,height-top-8)+'px');
 }
 addEventListener('resize',updateViewport);
 addEventListener('scroll',updateViewport,{passive:true});
 window.visualViewport?.addEventListener('resize',updateViewport);
 window.visualViewport?.addEventListener('scroll',updateViewport);
 new ResizeObserver(updateViewport).observe(header);
 updateViewport();
}
