@extends('layouts.app')

{{--
  View: auth/register.blade.php
  ----------------------------
  Simple registration mockup. Currently posts to the GET /login route as a
  placeholder. Replace with a proper registration endpoint and server-side
  validation before using in production.
--}}

@section('title', 'Daftar - JastipKu')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
@endpush

@section('content')
<div class="login-container">
  <div class="login-card">
    <h2>Buat Akun Baru</h2>
    <p>Lengkapi data diri Anda</p>
    <form action="{{ route('login') }}" method="GET">
      <div class="form-group">
        <label>Nama Lengkap</label>
        <div class="input-wrapper"><input type="text" placeholder="Masukkan nama" required /></div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <div class="input-wrapper"><input type="email" placeholder="Masukkan email" required /></div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-wrapper"><input type="password" placeholder="Password" required /></div>
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Daftar</button>
    </form>
    <p style="margin-top: 1.5rem;">Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 700; text-decoration: none;">Login</a></p>
  </div>
</div>
@endsection