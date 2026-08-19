@extends('layouts.app')

{{--
  View: pembeli/buat-pesanan.blade.php
  -----------------------------------
  Simple form for buyers to create a new request/pesanan. The form posts
  to OrderController@store (route pembeli.pesanan.store). Ensure CSRF token
  is present and validation occurs in the controller.
--}}

@section('title', 'Buat Pesanan Baru')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pesanan.css') }}">
@endpush

@section('content')
<div class="dashboard-layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-top">
      <a href="{{ route('home') }}" class="logo"><i class="fa-solid fa-bag-shopping"></i> Jastip<span>Ku</span></a>
      <ul class="sidebar-menu">
        <li><a href="{{ route('pembeli.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="{{ route('pembeli.buat-pesanan') }}" class="active"><i class="fa-regular fa-square-plus"></i> Buat Pesanan</a></li>
        <li><a href="{{ route('pembeli.riwayat') }}"><i class="fa-regular fa-clipboard"></i> Riwayat Pesanan</a></li>
        <li><a href="{{ route('pembeli.pembayaran') }}"><i class="fa-regular fa-credit-card"></i> Pembayaran</a></li>
      </ul>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="page-title">
      <h2>Buat Pesanan Baru</h2>
      <p>Isi form berikut untuk membuat pesanan jastip.</p>
    </div>

    <div class="form-card">
      <form action="{{ route('pembeli.pesanan.store') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="nama_barang">Nama Barang</label>
          <input type="text" id="nama_barang" name="nama_barang" placeholder="Contoh: Tas Charles & Keith" class="form-control" required />
        </div>

        <div class="form-group">
          <label for="kategori">Kategori</label>
          <select id="kategori" name="kategori" class="form-control" required>
            <option value="" disabled selected>Pilih Kategori</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Tas">Tas</option>
            <option value="Sepatu">Sepatu</option>
            <option value="Kosmetik">Kosmetik</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>

        <div class="form-group">
          <label for="brand">Nama Toko / Brand</label>
          <input type="text" id="brand" name="brand" placeholder="Contoh: Charles & Keith" class="form-control" />
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="lokasi">Lokasi Toko</label>
            <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Jakarta, Indonesia" class="form-control" />
          </div>

          <div class="form-group">
            <label for="harga">Estimasi Harga (Rp)</label>
            <input type="number" id="harga" name="harga" placeholder="Contoh: 200000" class="form-control" required />
          </div>
        </div>

        <div class="form-group">
          <label for="keterangan">Keterangan Tambahan</label>
          <textarea id="keterangan" name="keterangan" rows="4" placeholder="Tuliskan detail barang, warna, ukuran, dll." class="form-control"></textarea>
        </div>

        <button type="submit" class="btn-submit">Kirim Pesanan</button>
      </form>
    </div>
  </main>
</div>
@endsection