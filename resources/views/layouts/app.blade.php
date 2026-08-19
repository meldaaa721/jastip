<!DOCTYPE html>
<html lang="id">
<!--
  Layout: layouts/app.blade.php
  ----------------------------
  Base layout used across views. Provides the <head> block, font and
  stylesheet includes and yields the page content. Use @stack('styles')
  and @stack('scripts') to inject per-page assets.
-->
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'JastipHub')</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  @stack('styles')
</head>
<body>
  @yield('content')
  <script src="{{ asset('js/script.js') }}"></script>
  @stack('scripts')
</body>
</html>