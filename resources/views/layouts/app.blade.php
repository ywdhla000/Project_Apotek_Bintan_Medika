<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') — Bintan Medika</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"><link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
<style>.alert{padding:.8rem 1rem;border-radius:14px;font-size:.88rem}.alert--bad{background:#fde9eb;color:#8a1d25}</style>
@stack('css')</head>
<body>
<div class="bar"><a href="{{ route('etalase') }}" class="brand"><span class="brand__mark"><img src="{{ asset('assets/img/logo.png') }}" alt=""></span><span class="brand__name">Bintan Medika</span></a>
<nav><a href="{{ route('etalase') }}">Etalase</a><a href="{{ route('keranjang') }}">Keranjang</a><a href="{{ route('riwayat') }}">Riwayat</a>
<form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit" id="logout" style="background:none;border:0;cursor:pointer;font:inherit;color:inherit">Keluar</button></form></nav></div>
<main class="wrap">
@if($errors->any())<div class="alert alert--bad" style="margin-bottom:1rem">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')
</main>
<div class="toast" id="toast"></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
@if(session('ok'))<script>toast(@json(session('ok')))</script>@endif
@stack('js')
</body></html>
