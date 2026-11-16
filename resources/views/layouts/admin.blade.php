<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') — Bintan Medika</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"><link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}"><link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
@stack('css')</head>
<body><div class="dash">
<aside class="sidebar">
<div class="brand brand--on-dark sidebar__brand"><span class="brand__mark"><img src="{{ asset('assets/img/logo.png') }}" alt=""></span><span><span class="brand__name" style="display:block">Bintan Medika</span><span class="brand__tag" style="display:block;color:rgba(255,255,255,.55)">PANEL ADMIN</span></span></div>
<p class="sidebar__section">Menu Utama</p>
<nav class="sidebar__nav">
@foreach([['admin.dashboard','Ringkasan'],['admin.obat.index','Data Obat'],['admin.supplier.index','Data Supplier'],['admin.pesanan','Pesanan'],['admin.konfirmasi','Konfirmasi Bayar'],['admin.scan','Scan QR']] as [$rt,$lb])
<a href="{{ route($rt) }}" class="sidebar__link {{ request()->routeIs($rt) ? 'is-active' : '' }}">{{ $lb }}</a>
@endforeach
</nav>
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="logout" id="logout" style="border:0;width:100%;cursor:pointer;font-family:inherit;font-size:inherit">⎋ Keluar</button></form>
</aside>
<div class="dash__main">
@php $al = \App\Models\Obat::alerts(); @endphp
<header class="dash__header"><div><h1 class="dash__title">@yield('title')</h1>@hasSection('subtitle')<p class="dash__date">@yield('subtitle')</p>@endif</div>
<div class="dash__headright"><div class="notif"><button class="iconbtn" id="bell" aria-label="Notifikasi"><svg viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0c0 4 1.5 5.5 1.5 5.5H4.5S6 13 6 9Z" stroke="currentColor" stroke-width="1.6"/><path d="M10 19a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="1.6"/></svg><span class="iconbtn__badge" id="bc" @if(!count($al)) hidden @endif>{{ count($al) }}</span></button>
<div class="notif__list" id="nl">@forelse($al as $a)<p>{{ $a }}</p>@empty<p>Tidak ada peringatan.</p>@endforelse</div></div>
<span class="userchip"><span class="userchip__meta"><span class="userchip__name">{{ auth()->user()->name }}</span><span class="userchip__role">Admin</span></span></span></div></header>
@if($errors->any())<div class="alertbox">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')
</div></div>

{{-- modal generik: isi diambil dari <template id="..."> lewat atribut data-tpl --}}
<div class="modal" id="m"><div class="modal__box"><h3 id="mt"></h3>
<form id="mf" method="POST" enctype="multipart/form-data">@csrf<input type="hidden" name="_method" id="mm" value="POST"><div id="mb"></div></form></div></div>
<div class="toast" id="toast"></div>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/admin.js') }}"></script>
@if(session('ok'))<script>toast(@json(session('ok')))</script>@endif
@stack('js')
</body></html>
