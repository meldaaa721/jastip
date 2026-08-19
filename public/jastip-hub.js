/*
 JASTIP HUB — Interaction & animations (plain JS)
 -----------------------------------------------
 Purpose: Small collection of UI behaviors for the JASTIP HUB mockup.
 - Sidebar toggle
 - Metric count-up animation
 - Table search/filter demo
 - Notification/button demo handlers
 - Track widget progress animation and mini chart drawing

 This file is intentionally dependency-free (vanilla JS) so it can be
 inlined into Blade views during development or served from public/ for
 reuse. Replace alert() demos with real modals or AJAX calls for production.
 */
// JASTIP HUB — Interaction & animations (plain JS)
document.addEventListener('DOMContentLoaded',function(){
  // Sidebar toggle
  const sidebar = document.getElementById('sidebar');
  const hamburger = document.getElementById('hamburger');
  hamburger && hamburger.addEventListener('click', ()=>{
    sidebar.classList.toggle('collapsed');
    document.body.classList.toggle('menu-open');
  });

  // Metric count-up animation
  const counters = document.querySelectorAll('.metric-value');
  counters.forEach(el => {
    const target = parseInt(el.dataset.count || el.textContent.replace(/[^0-9]/g,''),10) || 0;
    const prefix = el.dataset.prefix || '';
    let cur = 0;
    const dur = 1200;
    const stepTime = Math.max(20, Math.floor(dur/Math.max(1,target/10)));
    const start = performance.now();
    function tick(now){
      const p = Math.min(1,(now-start)/dur);
      const v = Math.floor(p*target);
      el.textContent = prefix + v.toLocaleString();
      if(p<1) requestAnimationFrame(tick);
      else el.textContent = prefix + (target>=1000?Math.round(target/1000)+'k':target);
    }
    requestAnimationFrame(tick);
  });

  // Search/filter (demo: just filter by keyword on existing rows)
  const searchBtn = document.getElementById('searchBtn');
  const keyword = document.getElementById('keyword');
  const requestsBody = document.getElementById('requestsBody');

  function filterTable(){
    const kw = (keyword.value || '').toLowerCase();
    Array.from(requestsBody.querySelectorAll('tr')).forEach(tr=>{
      const txt = tr.textContent.toLowerCase();
      tr.style.display = txt.includes(kw) ? '' : 'none';
    });
  }
  searchBtn && searchBtn.addEventListener('click', filterTable);
  keyword && keyword.addEventListener('keyup', function(e){ if(e.key==='Enter') filterTable(); });

  // Notification bell simple pulse
  const notifBtn = document.getElementById('notifBtn');
  if(notifBtn){
    notifBtn.addEventListener('click', ()=>{
      notifBtn.classList.add('active');
      setTimeout(()=>notifBtn.classList.remove('active'),800);
      alert('You have 1 new notification (demo)');
    });
  }

  // Track widget simple flow animation and mini chart
  const trackBtn = document.getElementById('trackBtn');
  const progressSteps = document.querySelectorAll('#progressSteps .step.small');
  trackBtn && trackBtn.addEventListener('click', ()=>{
    // simple progress animation demo
    progressSteps.forEach((s,i)=>{
      setTimeout(()=>{
        progressSteps.forEach(x=>x.classList.remove('active'));
        s.classList.add('active');
      }, i*900);
    });
    // draw random chart trend
    drawMiniChart();
  });

  // Mini line chart
  function drawMiniChart(){
    const canvas = document.getElementById('miniChart');
    if(!canvas) return;
    const ctx = canvas.getContext('2d');
    const w = canvas.width, h = canvas.height; ctx.clearRect(0,0,w,h);
    // Generate demo data
    const pts = 16; const values = Array.from({length:pts},()=>Math.random()*0.8+0.2);
    ctx.lineWidth = 2; ctx.strokeStyle = 'rgba(15,107,103,0.95)'; ctx.beginPath();
    values.forEach((v,i)=>{
      const x = (i/(pts-1))*w; const y = h - v*h;
      if(i===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
    });
    ctx.stroke();
    // fill gradient
    const grad = ctx.createLinearGradient(0,0,0,h); grad.addColorStop(0,'rgba(15,107,103,0.12)'); grad.addColorStop(1,'rgba(15,107,103,0.02)');
    ctx.lineTo(w,h); ctx.lineTo(0,h); ctx.closePath(); ctx.fillStyle = grad; ctx.fill();
  }
  drawMiniChart();

  // Table horizontal scroll hint animation
  const tableWrap = document.querySelector('.table-wrap');
  if(tableWrap){
    tableWrap.addEventListener('scroll', ()=>{
      const hint = tableWrap.querySelector('.scroll-hint');
      if(!hint) return;
      hint.style.opacity = tableWrap.scrollLeft>20? '0' : '1';
    });
  }

  // small entrance animations
  requestAnimationFrame(()=>{
    document.querySelectorAll('.card').forEach((c,i)=>{
      c.style.opacity = 0; c.style.transform='translateY(10px)';
      setTimeout(()=>{ c.style.transition='all 520ms cubic-bezier(.2,.9,.2,1)'; c.style.opacity=1; c.style.transform='translateY(0)'; }, i*80);
    });
  });

});
