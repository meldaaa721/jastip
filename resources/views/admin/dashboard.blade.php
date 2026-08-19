<!doctype html>
<html lang="en">
{{--
  View: admin/dashboard.blade.php
  -------------------------------
  Purpose: Admin dashboard mockup. Shows metrics, request table, quick actions
  and the track widget. This view is intentionally UI-first and uses
  public/jastip-hub.css and inline JS interactions for demo purposes.

  Notes:
  - For production, replace demo JS alerts with modals and real API calls.
  - Protect this route with middleware to ensure only authorized admins can access.
--}}
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>JASTIP HUB — Admin Dashboard Mockup</title>
  <link rel="stylesheet" href="{{ asset('jastip-hub.css') }}">
</head>
<body>
  <div class="app-bg">
    <header class="topbar">
      <div class="brand">
        <img src="{{ asset('img/LJ-bruh.png') }}" alt="JASTIP HUB" class="logo">
        <span class="brand-text">JASTIP HUB</span>
      </div>
      <nav class="topnav">
        <a href="#">Home</a>
        <a href="#">How it works</a>
        <a href="#">Request a Trip</a>
        <a href="#">Track Order</a>
        <a href="#">Shop</a>
      </nav>
      <div class="top-actions">
        <div class="profile">
          <div class="profile-avatar">AA</div>
          <div class="profile-info">
            <div class="name">Alex</div>
            <div class="role">Admin</div>
          </div>
        </div>
        <button class="icon-btn" id="notifBtn" aria-label="Notifications">
          <span class="bell">🔔</span>
          <span class="badge">1</span>
        </button>
        <button class="icon-btn" aria-label="Settings">⚙️</button>
        <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;">
          @csrf
          <button type="submit" class="logout">Logout</button>
        </form>
      </div>
    </header>

    <div class="layout">
      <aside class="sidebar" id="sidebar">
        <ul class="menu">
          <li class="menu-item active">📊 Dashboard</li>
          <li class="menu-item">👥 User Management</li>
          <li class="menu-item">🧳 Traveler Management</li>
          <li class="menu-item">📬 Request Management</li>
          <li class="menu-item">🧾 Order Management</li>
          <li class="menu-item">💳 Payment & Fees</li>
          <li class="menu-item">📝 Content Management (CMS)</li>
          <li class="menu-item">📈 Analytics</li>
        </ul>
        <div class="sidebar-bottom">⚙️ Settings</div>
      </aside>

      <main class="main">
        <section class="metrics">
          <div class="card metric">
            <div class="metric-title">Total Users</div>
            <div class="metric-value" data-count="15200">15,200</div>
          </div>
          <div class="card metric">
            <div class="metric-title">Active Travelers</div>
            <div class="metric-value" data-count="1200">1,200</div>
          </div>
          <div class="card metric">
            <div class="metric-title">Live Requests</div>
            <div class="metric-value" data-count="350">350</div>
          </div>
          <div class="card metric">
            <div class="metric-title">Total Revenue</div>
            <div class="metric-value" data-prefix="$" data-count="125000">$125k</div>
          </div>
        </section>

        <section class="panel latest-requests card">
          <div class="panel-head">
            <h3>Latest Request Management (Admin View)</h3>
            <div class="filters">
              <select id="countrySelect"><option>All Countries</option><option>Japan</option><option>South Korea</option></select>
              <select id="citySelect"><option>All Cities</option><option>Tokyo</option><option>Seoul</option></select>
              <input id="keyword" placeholder="Keyword (e.g., PS5, skincare)" />
              <button id="searchBtn" class="primary">Search</button>
            </div>
          </div>

          <div class="table-wrap">
            <table class="requests-table">
              <thead>
                <tr><th>Request</th><th>Budget</th><th>Status</th><th>Actions</th></tr>
              </thead>
              <tbody id="requestsBody">
                <tr>
                  <td>Sony PS5 from Tokyo</td>
                  <td>$499</td>
                  <td><span class="pill pending">Pending Match</span></td>
                  <td><button class="btn">Review</button> <button class="btn outline">Match Traveler</button></td>
                </tr>
                <tr>
                  <td>Skincare set from Seoul</td>
                  <td>$120</td>
                  <td><span class="pill cancelled">Canceled</span></td>
                  <td><button class="btn">Review</button> <button class="btn outline">Match Traveler</button></td>
                </tr>
                <tr>
                  <td>AirPods Pro from Tokyo</td>
                  <td>$199</td>
                  <td><span class="pill inprogress">In Progress</span></td>
                  <td><button class="btn">Review</button> <button class="btn outline">Match Traveler</button></td>
                </tr>
              </tbody>
            </table>
            <div class="scroll-hint">⇆ Scroll for more →</div>
          </div>
        </section>

       

      </main>
    </div>

    <div class="track-widget" id="trackWidget">
      <h4>TRACK YOUR ORDER</h4>
      <div class="track-body">
        <input id="orderInput" placeholder="Enter Order ID or Resi Number" />
        <button id="trackBtn" class="primary">Track</button>
      </div>
      <div class="progress-steps" id="progressSteps">
        <div class="step small active">Request Sent</div>
        <div class="step small">Traveler Found</div>
        <div class="step small">In Transit</div>
        <div class="step small">Delivered</div>
      </div>
      <canvas id="miniChart" width="300" height="60"></canvas>
    </div>

  </div>

  <script>
// JASTIP HUB — Interaction & animations (plain JS)
(function(){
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
      const dur = 1200;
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
})();
</script>
</body>
</html>
