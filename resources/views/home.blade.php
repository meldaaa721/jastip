@extends('layouts.app')

@section('title', 'JastipHub - Titip Belanja Jadi Lebih Mudah')

{{--
  View: home.blade.php
  ---------------------
  Purpose: Public landing / mockup page for JASTIP HUB. Contains the hero,
  category cards and calls to action. Styling comes from public/jastip-hub.css
  and the interactive behaviors are inlined or loaded from public/jastip-hub.js.

  Notes:
  - Keep logic out of the view; use controllers to populate dynamic data.
  - Use Blade @auth/@guest blocks if you want to show Login/Logout conditionally.
--}}

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/home.css') }}" />
  <link rel="stylesheet" href="{{ asset('jastip-hub.css') }}" />
@endpush

@section('content')
  <header class="topbar">
    <div class="brand">
      <a href="{{ route('home') }}"><img src="{{ asset('img/LJ-bruh.png') }}" class="logo" alt="JASTIP HUB"></a>
      <span class="brand-text">JASTIP HUB</span>
    </div>
    <nav class="topnav">
      <a href="#" data-action="home">Beranda</a>
      <a href="#" data-action="how">Cara Kerja</a>
      <a href="#" data-action="categories">Kategori</a>
      <a href="#" data-action="about">Tentang Kami</a>
    </nav>
    <div class="top-actions">
      <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
      <a href="{{ route('register') }}" class="btn btn-outline">Daftar</a>
    </div>
  </header>

  <section class="hero-section">
    <div class="hero-content">
      <h1>Titip Belanja Jadi Lebih Mudah</h1>
      <p>JastiHub membantu kamu mendapatkan barang impian dengan mudah dan terpercaya.</p>
      <div class="hero-buttons">
        <a href="{{ route('pembeli.buat-pesanan') }}" class="btn btn-outline">Buat Pesanan</a>
        <a href="{{ route('jastiper.dashboard') }}" class="btn btn-outline">Daftar Jastiper</a>
      </div>
    </div>
    <div class="hero-image">
      <img loading="lazy" src="{{ asset('img/wolfgang-weiser-Pc6pZfzEN9A-unsplash.jpg') }}" alt="Hero Illustration - Pelabuhan" style="width:420px;border-radius:20px;" onerror="this.src='https://via.placeholder.com/1200x800'" />
    </div>
  </section>

  <section class="category-section">
    <h3>Kategori Populer</h3>
    <div class="category-grid">
      <div class="category-card"><i class="fa-solid fa-shirt"></i><span>Pakaian</span></div>
      <div class="category-card"><i class="fa-solid fa-bag-shopping"></i><span>Tas</span></div>
      <div class="category-card"><i class="fa-solid fa-shoe-prints"></i><span>Sepatu</span></div>
      <div class="category-card"><i class="fa-solid fa-pump-soap"></i><span>Kosmetik</span></div>
      <div class="category-card"><i class="fa-solid fa-mobile-screen-button"></i><span>Elektronik</span></div>
      <div class="category-card"><i class="fa-solid fa-ellipsis"></i><span>Lainnya</span></div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      // Navbar link actions (smooth scroll or demo alert)
      document.querySelectorAll('.topnav a').forEach(a=>{
        a.addEventListener('click', function(e){
          e.preventDefault();
          const action = this.dataset.action;
          if(action==='home') window.scrollTo({top:0,behavior:'smooth'});
          else if(action==='how') document.querySelector('.hero-section')?.scrollIntoView({behavior:'smooth'});
          else if(action==='categories') document.querySelector('.category-section')?.scrollIntoView({behavior:'smooth'});
          else alert('Tentang Kami — JASTIP HUB (demo)');
        });
      });

      // Make hero buttons confirm or navigate
      document.querySelectorAll('.hero-buttons a').forEach(a=>{
        a.addEventListener('click', function(e){
          // default hrefs exist for production routes; if it's '#', show demo
          if(this.getAttribute('href')==='#' || this.getAttribute('href')===null){
            e.preventDefault(); alert(this.textContent.trim() + ' - aksi demo dijalankan');
          }
        });
      });

      // Category cards clickable
      document.querySelectorAll('.category-card').forEach(card=>{
        card.style.cursor = 'pointer';
        card.addEventListener('click', ()=> alert('Melihat kategori: ' + card.textContent.trim()));
      });

      // Make all table action buttons clickable (review, match)
      document.querySelectorAll('.requests-table .btn').forEach(btn=>{
        btn.addEventListener('click', function(e){
          const label = this.textContent.trim();
          const row = this.closest('tr');
          const title = row ? row.children[0].textContent.trim() : '';
          if(label.toLowerCase().includes('review')){
            alert('Review request: ' + title + ' (detail modal demo)');
          } else if(label.toLowerCase().includes('match')){
            const traveler = prompt('Masukkan ID Traveler untuk mencocokkan dengan "' + title + '" (demo)');
            if(traveler) alert('Matched ' + title + ' dengan Traveler ID ' + traveler + ' (demo)');
          } else {
            alert(label + ' clicked');
          }
        });
      });

      // Quick action buttons behavior (navigate if route exists, else demo)
      document.querySelectorAll('.quick-actions .btn, .quick-actions .btn-primary').forEach(b=>{
        b.addEventListener('click', function(e){
          const txt = this.textContent.trim();
          if(txt.toLowerCase().includes('new request')){
            // try navigate to pembeli.buat-pesanan if route exists in href
            if(this.tagName.toLowerCase()==='a' && this.href){ return; }
            alert('Membuka form Buat Pesanan (demo)');
          } else if(txt.toLowerCase().includes('add traveler')){
            alert('Form Tambah Traveler (demo)');
          } else if(txt.toLowerCase().includes('export')){
            alert('Menyiapkan export CSV (demo)');
          } else if(txt.toLowerCase().includes('send announcement')){
            const msg = prompt('Masukkan pesan pengumuman untuk dikirim:');
            if(msg) alert('Pengumuman terkirim: "' + msg + '" (demo)');
          }
        });
      });

      // Track widget
      const trackBtn = document.getElementById('trackBtn');
      trackBtn && trackBtn.addEventListener('click', function(){
        const id = document.getElementById('orderInput')?.value || prompt('Masukkan Order ID/Resi:');
        if(!id) return alert('Masukkan Order ID atau Resi untuk pelacakan');
        alert('Melacak Order: ' + id + ' (demo)');
        // animate progress
        const steps = document.querySelectorAll('#progressSteps .step.small');
        steps.forEach(s=>s.classList.remove('active'));
        let i=0; const t=setInterval(()=>{ if(i<steps.length){ steps[i].classList.add('active'); i++; } else clearInterval(t); },700);
      });

      // Make top action links usable (logout/settings/notifications) if present
      document.querySelectorAll('.top-actions .icon-btn, .top-actions .logout').forEach(el=>{
        el.addEventListener('click', function(e){
          if(this.classList.contains('logout')){ if(!confirm('Yakin ingin logout?')) e.preventDefault(); else { alert('Logout (demo)'); }}
          else if(this.id==='notifBtn'){ alert('Notifikasi: Anda memiliki 1 notifikasi (demo)'); }
          else alert(this.textContent.trim() + ' clicked (demo)');
        });
      });

    });
  </script>
@endsection