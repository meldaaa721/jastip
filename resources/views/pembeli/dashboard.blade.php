@extends('layouts.app')

{{--
  View: pembeli/dashboard.blade.php
  --------------------------------
  Buyer dashboard showing quick stats and recent orders. All stat cards
  are links to relevant pages so buttons are interactive and navigable.

  Note: Controllers provide the $orders and totals used in this view.
--}}

@section('title', 'Dashboard Pembeli')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<div class="dashboard-layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-top">
      <a href="{{ route('home') }}" class="logo"><i class="fa-solid fa-bag-shopping"></i> Jastip<span>Ku</span></a>
      <ul class="sidebar-menu">
        <li><a href="{{ route('pembeli.dashboard') }}" class="active"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="{{ route('pembeli.buat-pesanan') }}"><i class="fa-regular fa-square-plus"></i> Buat Pesanan</a></li>
        <li><a href="{{ route('pembeli.riwayat') }}"><i class="fa-regular fa-clipboard"></i> Riwayat Pesanan</a></li>
        <li><a href="{{ route('pembeli.pembayaran') }}"><i class="fa-regular fa-credit-card"></i> Pembayaran</a></li>
      </ul>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="page-title">
      <h2>Selamat Datang, Nica 👋</h2>
      <p>Kelola pesanan jastipmu di sini.</p>
    </div>

    <!-- Stat Cards (Bisa Diklik Semuanya!) -->
    <div class="stats-grid">
      <a href="{{ route('pembeli.riwayat') }}" class="stat-card clickable">
        <div>
          <h3>{{ $totalDiproses }}</h3>
          <p>Pesanan Diproses</p>
        </div>
        <div class="icon-box red"><i class="fa-regular fa-clock"></i></div>
      </a>

      <a href="{{ route('pembeli.riwayat') }}" class="stat-card clickable">
        <div>
          <h3>{{ $totalDikirim }}</h3>
          <p>Pesanan Dikirim</p>
        </div>
        <div class="icon-box blue"><i class="fa-solid fa-truck"></i></div>
      </a>

      <a href="{{ route('pembeli.riwayat') }}" class="stat-card clickable">
        <div>
          <h3>{{ $totalSelesai }}</h3>
          <p>Pesanan Selesai</p>
        </div>
        <div class="icon-box green"><i class="fa-regular fa-circle-check"></i></div>
      </a>

      <a href="{{ route('pembeli.pembayaran') }}" class="stat-card clickable">
        <div>
          <h3>Rp {{ number_format($totalBayar, 0, ',', '.') }}</h3>
          <p>Total Pembayaran</p>
        </div>
        <div class="icon-box yellow"><i class="fa-solid fa-wallet"></i></div>
      </a>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <div class="table-container">
      <h3>Pesanan Terbaru</h3>
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $index => $order)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td><strong>{{ $order->nama_barang }}</strong></td>
              <td>{{ $order->created_at->format('d M Y') }}</td>
              <td>
                <span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span>
              </td>
              <td>
                <a href="{{ route('pembeli.riwayat') }}" class="btn-outline-sm">Detail</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="empty-table">Belum ada pesanan terbaru.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="see-all-link">
        <a href="{{ route('pembeli.riwayat') }}">Lihat semua pesanan &rarr;</a>
      </div>
    </div>
  </main>
</div>
@endsection