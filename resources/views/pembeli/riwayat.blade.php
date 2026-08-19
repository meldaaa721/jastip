@extends('layouts.app')

{{--
  View: pembeli/riwayat.blade.php
  --------------------------------
  Displays buyer order history. This view performs small presentation logic
  (e.g., calculating service fee) — keep heavier calculations in controllers
  where necessary.
--}}

@section('title', 'Riwayat Pesanan')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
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
        <li><a href="{{ route('pembeli.riwayat') }}" class="active"><i class="fa-regular fa-clipboard"></i> Riwayat Pesanan</a></li>
        <li><a href="{{ route('pembeli.pembayaran') }}"><i class="fa-regular fa-credit-card"></i> Pembayaran</a></li>
      </ul>
    </div>
  </aside>

  <!-- Content -->
  <main class="main-content">
    <div class="page-title">
      <h2>Riwayat Pesanan</h2>
      <p>Daftar semua pesanan yang pernah Anda buat.</p>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Tanggal</th>
            <th>Harga Barang</th>
            <th>Ongkos Jastip</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $index => $order)
            @php
              $ongkosJastip = $order->harga * 0.10;
              $totalBayar   = $order->harga + $ongkosJastip;
            @endphp
            <tr>
              <td>{{ $index + 1 }}</td>
              <td><strong>{{ $order->nama_barang }}</strong></td>
              <td>{{ $order->created_at->format('d M Y') }}</td>
              <td>Rp {{ number_format($order->harga, 0, ',', '.') }}</td>
              <td>Rp {{ number_format($ongkosJastip, 0, ',', '.') }}</td>
              <td><strong>Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong></td>
              <td>
                <span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span>
              </td>
              <td>
                <button class="btn btn-outline-sm">Detail</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="empty-state">
                Belum ada pesanan yang tersimpan di database.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
@endsection