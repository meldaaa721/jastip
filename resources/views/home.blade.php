@extends('layouts.app')

@section('title', 'JastipKu - Titip Belanja Jadi Lebih Mudah')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/home.css') }}" />
@endpush

@section('content')
  <header class="landing-header">
    <a href="{{ route('home') }}" class="logo"><i class="fa-solid fa-bag-shopping"></i> Jastip<span>Ku</span></a>
    <ul class="landing-nav">
      <li><a href="#" class="active">Beranda</a></li>
      <li><a href="#">Cara Kerja</a></li>
      <li><a href="#">Kategori</a></li>
      <li><a href="#">Tentang Kami</a></li>
    </ul>
    <div class="landing-auth">
      <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
      <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
    </div>
  </header>

  <section class="hero-section">
    <div class="hero-content">
      <h1>Titip Belanja Jadi Lebih Mudah</h1>
      <p>JastipKu membantu kamu mendapatkan barang impian dengan mudah dan terpercaya.</p>
      <div class="hero-buttons">
        <a href="{{ route('pembeli.buat-pesanan') }}" class="btn btn-primary">Buat Pesanan</a>
        <a href="{{ route('jastiper.dashboard') }}" class="btn btn-outline">Daftar Jastiper</a>
      </div>
    </div>
    <div class="hero-image">
      <img src="{{ asset('images/hero.png') }}" alt="Hero Illustration" onerror="this.src='https://via.placeholder.com/380x280'" />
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
@endsection