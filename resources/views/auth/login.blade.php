@php $tab = old('_form', 'masuk'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk / Daftar — Bintan Medika</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
<style>.ferr{color:#b42318;font-size:.85rem;margin:.2rem 0 .6rem}</style>
</head>
<body class="auth-body">
<div class="auth-shell">
  <section class="auth-hero">
    <div class="brand brand--on-dark"><span class="brand__mark" aria-hidden="true"><img src="{{ asset('assets/img/logo.png') }}"></span><span class="brand__name">Bintan Medika</span></div>
    <div class="auth-hero__illustration"><img src="{{ asset('assets/img/apoteker.jpg') }}" alt="Apoteker Bintan Medika"></div>
    <h1 class="auth-hero__title">Kelola Apotik &amp; Pasokan Obat Lebih Cepat</h1>
    <p class="auth-hero__sub">Sistem terintegrasi untuk stok apotek, resep digital, dan pemesanan obat tanpa antre.</p>
    <ul class="auth-hero__list"><li>Stok obat selalu terpantau realtime</li><li>Verifikasi resep langsung oleh apoteker</li><li>Laporan pesanan &amp; supplier lengkap</li></ul>
    <span class="auth-hero__blob auth-hero__blob--1" aria-hidden="true"></span>
  </section>

  <section class="auth-form">
    <div class="authtabs" role="tablist" aria-label="Masuk atau daftar">
      <button class="authtabs__btn {{ $tab==='masuk'?'is-active':'' }}" data-tab="masuk" role="tab" aria-selected="{{ $tab==='masuk'?'true':'false' }}">Masuk</button>
      <button class="authtabs__btn {{ $tab==='daftar'?'is-active':'' }}" data-tab="daftar" role="tab" aria-selected="{{ $tab==='daftar'?'true':'false' }}">Daftar</button>
    </div>

    <form id="formMasuk" class="authform" action="{{ url('/login') }}" method="POST" @if($tab!=='masuk') hidden @endif>
      @csrf <input type="hidden" name="_form" value="masuk">
      @if($tab==='masuk') @foreach($errors->all() as $e)<p class="ferr" role="alert">{{ $e }}</p>@endforeach @endif
      <label class="field"><span class="field__label">Email atau No. HP</span><input type="text" name="identifier" placeholder="nama@email.com" value="{{ $tab==='masuk' ? old('identifier') : '' }}" required></label>
      <label class="field"><span class="field__label">Kata Sandi</span><input type="password" name="password" placeholder="••••••••" required></label>
      <div class="field-row"><label class="checkbox"><input type="checkbox" name="remember" value="1"><span>Ingat saya</span></label><a href="#" class="link">Lupa kata sandi?</a></div>
      <button type="submit" class="btn btn-primary auth-submit">Masuk</button>
      <p class="authform__hint">Belum punya akun? <a href="#" class="link link--strong" data-goto="daftar">Daftar di sini</a></p>
      <p class="authform__hint" style="margin-top:1.25rem;font-size:.8rem;color:#94a3b8">Staf apotik? <a href="{{ route('admin.login') }}" class="link">Portal Staf →</a></p>
    </form>

    <form id="formDaftar" class="authform" action="{{ route('daftar') }}" method="POST" @if($tab!=='daftar') hidden @endif>
      @csrf <input type="hidden" name="_form" value="daftar">
      @if($tab==='daftar') @foreach($errors->all() as $e)<p class="ferr" role="alert">{{ $e }}</p>@endforeach @endif
      <label class="field"><span class="field__label">Nama Lengkap</span><input type="text" name="name" placeholder="Nama kamu" value="{{ old('name') }}" required></label>
      <label class="field"><span class="field__label">Email atau No. HP</span><input type="text" name="identifier" placeholder="nama@email.com" value="{{ $tab==='daftar' ? old('identifier') : '' }}" required></label>
      <label class="field"><span class="field__label">Kata Sandi</span><input type="password" name="password" placeholder="Minimal 8 karakter" required minlength="8"></label>
      <button type="submit" class="btn btn-primary auth-submit">Daftar</button>
      <p class="authform__hint">Sudah punya akun? <a href="#" class="link link--strong" data-goto="masuk">Masuk di sini</a></p>
    </form>
  </section>
</div>
<script src="{{ asset('assets/js/login.js') }}"></script>
</body>
</html>
