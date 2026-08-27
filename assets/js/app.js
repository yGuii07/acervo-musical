document.addEventListener('DOMContentLoaded',()=>{
  const button=document.querySelector('.nav-toggle');
  const nav=document.querySelector('.main-nav');
  if(!button||!nav)return;

  const closeMenu=()=>{
    nav.classList.remove('open');
    button.setAttribute('aria-expanded','false');
  };

  button.setAttribute('aria-expanded','false');
  button.addEventListener('click',()=>{
    const isOpen=nav.classList.toggle('open');
    button.setAttribute('aria-expanded',isOpen?'true':'false');
  });
  nav.addEventListener('click',event=>{
    if(event.target.closest('a'))closeMenu();
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape')closeMenu();
  });
});
