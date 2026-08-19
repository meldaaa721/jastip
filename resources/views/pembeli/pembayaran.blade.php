@extends('layouts.app')

{{--
  View: pembeli/pembayaran.blade.php
  ----------------------------------
  Lightweight payment page showing order summary and a mock payment form.
  For production integrate with a real payment gateway and replace the
  simple GET form with proper POST endpoints and CSRF protection.
--}}

@section('title', 'Pembayaran')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pembayaran.css') }}">
@endpush

@section('content')
<div class="dashboard-layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-top">
      <a href="{{ route('home') }}" class="logo"><i class="fa-solid fa-bag-shopping"></i> Jastip<span>Ku</span></a>
      <ul class="sidebar-menu">
        <li><a href="{{ route('pembeli.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="{{ route('pembeli.buat-pesanan') }}"><i class="fa-regular fa-square-plus"></i> Buat Pesanan</a></li>
        <li><a href="{{ route('pembeli.riwayat') }}"><i class="fa-regular fa-clipboard"></i> Riwayat Pesanan</a></li>
        <li><a href="{{ route('pembeli.pembayaran') }}" class="active"><i class="fa-regular fa-credit-card"></i> Pembayaran</a></li>
      </ul>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="page-title">
      <h2>Pembayaran</h2>
      <p>Lakukan pembayaran untuk pesanan Anda.</p>
    </div>

    <div class="payment-card">
      @if($order)
        @php
          $hargaBarang = $order->harga;
          $ongkosJastip = $hargaBarang * 0.10; // Ongkos Jastip 10%
          $biayaAdmin = 5000;
          $totalBayar = $hargaBarang + $ongkosJastip + $biayaAdmin;
        @endphp

        <div class="order-summary-header">
          <small>Pesanan:</small>
          <h4>{{ $order->nama_barang }}</h4>
        </div>

        <div class="payment-row">
          <span>Harga Barang</span>
          <span>Rp {{ number_format($hargaBarang, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row">
          <span>Ongkos Jastip (10%)</span>
          <span>Rp {{ number_format($ongkosJastip, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row">
          <span>Biaya Admin</span>
          <span>Rp {{ number_format($biayaAdmin, 0, ',', '.') }}</span>
        </div>

        <div class="payment-row total">
          <span>Total Bayar</span>
          <span class="price-total">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
        </div>

        <form action="{{ route('pembeli.riwayat') }}" method="GET">
          <div class="form-group">
            <label for="metode">Metode Pembayaran</label>
            <select id="metode" class="form-control" required>
              <option value="transfer">Transfer Bank (BCA / Mandiri)</option>
              <option value="qris">QRIS / E-Wallet</option>
            </select>
          </div>

          <button type="submit" class="btn-pay">Bayar Sekarang</button>
        </form>
      @else
        <div class="empty-box">
          <p>Belum ada pesanan aktif yang perlu dibayar.</p>
          <a href="{{ route('pembeli.buat-pesanan') }}">Buat Pesanan Sekarang &rarr;</a>
        </div>
      @endif
    </div>
  </main>
</div>
@endsection