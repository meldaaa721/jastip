@extends('layouts.app')

{{--
  View: jastiper/dashboard.blade.php
  ---------------------------------
  Jastiper-facing dashboard listing incoming orders. Forms submit to
  OrderController@updateStatus via route jastiper.pesanan.update.
  The action hidden field indicates accept/reject behavior handled in controller.
--}}

@section('title', 'Dashboard Jastiper')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<div class="dashboard-layout">
  <!-- Sidebar Jastiper -->
  <aside class="sidebar">
    <div class="sidebar-top">
      <a href="{{ route('home') }}" class="logo"><i class="fa-solid fa-store"></i> Jastip<span>Jastiper</span></a>
      <ul class="sidebar-menu">
        <li><a href="{{ route('jastiper.dashboard') }}" class="active"><i class="fa-solid fa-house"></i> Pesanan Masuk</a></li>
        <li><a href="{{ route('home') }}"><i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar</a></li>
      </ul>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="page-title">
      <h2>Daftar Pesanan Masuk</h2>
      <p>Terima atau tolak pesanan dari customer.</p>
    </div>

    <div class="table-container" style="margin-top: 1.5rem;">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Customer</th>
            <th>Barang</th>
            <th>Estimasi Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $index => $order)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td><strong>Nica</strong></td>
              <td>{{ $order->nama_barang }}</td>
              <td>Rp {{ number_format($order->harga, 0, ',', '.') }}</td>
              <td>
                <span class="badge badge-status-{{ strtolower($order->status) }}">{{ $order->status }}</span>
              </td>
              <td>
                <div style="display: flex; gap: 0.5rem;">
                  <!-- Tombol Terima -->
                  <form action="{{ route('jastiper.pesanan.update', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="terima">
                    <button type="submit" class="btn" style="background: #22c55e; color: #fff; padding: 0.35rem 0.8rem; border-radius: 6px; border: none; cursor: pointer; font-weight: 600;">Terima</button>
                  </form>

                  <!-- Tombol Tolak -->
                  <form action="{{ route('jastiper.pesanan.update', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="tolak">
                    <button type="submit" class="btn" style="background: #ef4444; color: #fff; padding: 0.35rem 0.8rem; border-radius: 6px; border: none; cursor: pointer; font-weight: 600;">Tolak</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #a0aec0; padding: 2rem;">Belum ada pesanan masuk.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
@endsection