@extends('layouts.app')

@section('title', 'Login - JastipKu')

@section('content')

{{--
  View: auth/login.blade.php
  --------------------------
  Purpose: Simple login form used by the dev auth flow. The form POSTS to
  route('login.submit') where authentication is performed against the
  app_users table (see routes/web.php).

  Important: This view currently posts credentials to a closure in routes/web.php
  for lightweight development use. For production, wire this form to Laravel's
  Auth controllers or your own authentication controller.
--}}
<div style="max-width: 400px; margin: 4rem auto; padding: 2rem; background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h2 style="margin-bottom: 1.5rem; text-align: center; color: #ff4500;">Login ke JastipKu</h2>
    
    <!-- Ubah method jadi POST -->
    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px;">
        </div>
        
        <button type="submit" style="width: 100%; padding: 0.75rem; background: #ff4500; color: white; border: none; border-radius: 6px; font-weight: 700; cursor: pointer;">Masuk</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem;">
        Belum punya akun? <a href="{{ route('register') }}" style="color: #ff4500; text-decoration: none; font-weight: 600;">Daftar</a>
    </p>
</div>
@endsection