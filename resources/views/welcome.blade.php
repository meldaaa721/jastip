<!DOCTYPE html>
<html lang="id">
<!--
  View: welcome.blade.php
  -----------------------
  Purpose: Simple Blade landing view used as a lightweight welcome page.
  It contains the hero, navbar and category cards. For the full mockup see
  resources/views/home.blade.php which contains the integrated JASTIP HUB UI.

  Note: Keep presentation logic in views and push heavier logic into
  controllers. Replace hard-coded image URLs with asset()/storage links
  when moving to production.
-->
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JastipHub - Titip Belanja Jadi Lebih Mudah</title>
  <!-- Google Fonts: Inter / Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- FontAwesome untuk ikon kategori -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar">
    <div class="logo">
      <img src="{{ asset('img/LJ-bruh.png') }}" alt="logo JastipHub" class="logo-image">
      <span class="brand-text">JASTIP HUB</span>
    </div>
    <nav class="nav-links">
      <a href="#" class="active">Beranda</a>
      <a href="#">Cara Kerja</a>
      <a href="#">Kategori</a>
      <a href="#">Tentang Kami</a>
    </nav>
    <div class="auth-buttons">
      <a href="#" class="btn-login">Login</a>
      <a href="#" class="btn-register">Daftar</a>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <h1>Titip Belanja<br>Jadi Lebih Mudah</h1>
      <p>JastipHub membantu kamu mendapatkan barang impian dengan mudah dan terpercaya.</p>
      <div class="hero-buttons">
        <a href="#" class="btn-primary">Buat Pesanan</a>
        <a href="#" class="btn-secondary">Daftar Jastiper</a>
      </div>
    </div>
    <div class="hero-image">
      <!-- Kamu bisa mengganti URL gambar ini dengan ilustrasi kamu sendiri -->
      <img src="https://img.freepik.com/free-vector/online-shopping-concept-illustration_114360-1084.jpg" alt="Ilustrasi JastipHub">
    </div>
  </section>

  <!-- KATEGORI POPULER -->
  <section class="categories-section">
    <h2>Kategori Populer</h2>
    <div class="categories-grid">
      
      <div class="category-card">
        <i class="fa-solid fa-shirt icon"></i>
        <span>Pakaian</span>
      </div>

      <div class="category-card">
        <i class="fa-solid fa-bag-shopping icon"></i>
        <span>Tas</span>
      </div>

      <div class="category-card">
        <i class="fa-solid fa-shoe-prints icon"></i>
        <span>Sepatu</span>
      </div>

      <div class="category-card">
        <i class="fa-solid fa-spray-can icon"></i>
        <span>Kosmetik</span>
      </div>

      <div class="category-card">
        <i class="fa-solid fa-mobile-screen-button icon"></i>
        <span>Elektronik</span>
      </div>

      <div class="category-card">
        <i class="fa-solid fa-ellipsis icon"></i>
        <span>Lainnya</span>
      </div>

    </div>
  </section>

</body>
</html>