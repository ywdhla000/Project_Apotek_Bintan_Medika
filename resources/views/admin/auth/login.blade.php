@php $tab = old('_form', 'masuk'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk &amp; Daftar — Bintan Medika</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
<style>
  :root {
    --brand-blue: #0b57d0;
    --brand-blue-hover: #0842a0;
  }
  .btn-primary {
    background-color: var(--brand-blue) !important;
    border-color: var(--brand-blue) !important;
  }
  .btn-primary:hover {
    background-color: var(--brand-blue-hover) !important;
  }
  .link, .link--strong {
    color: var(--brand-blue) !important;
  }
  .authtabs-wrap {
    display: flex;
    background: #eef2f6;
    padding: 4px;
    border-radius: 99px;
    margin: 1.2rem 0 1.5rem;
  }
  .authtabs-btn {
    flex: 1;
    border: none;
    background: transparent;
    padding: 0.55rem 1rem;
    font-size: 0.88rem;
    font-weight: 600;
    color: #64748b;
    border-radius: 99px;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .authtabs-btn.is-active {
    background: #ffffff;
    color: var(--brand-blue);
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
  }
  .btn-toggle-eye svg { pointer-events: none; }
  .ferr { color: #b42318; font-size: .85rem; margin: .2rem 0 .6rem; }
</style>
</head>
<body class="auth-body auth-body--solo">
<section class="auth-form auth-form--card">
  <div class="brand">
    <span class="brand__mark"><img src="{{ asset('assets/img/logo.png') }}" alt="Logo"></span>
    <span>
      <span class="brand__name" style="display:block">Bintan Medika</span>
      <span class="brand__tag" style="display:block">Apotek &amp; Toko Sehat</span>
    </span>
  </div>

  <!-- Segmented Tabs Masuk & Daftar -->
  <div class="authtabs-wrap">
    <button type="button" class="authtabs-btn {{ $tab==='masuk' ? 'is-active' : '' }}" onclick="switchTab('masuk')">Masuk</button>
    <button type="button" class="authtabs-btn {{ $tab==='daftar' ? 'is-active' : '' }}" onclick="switchTab('daftar')">Daftar Akun</button>
  </div>

  <!-- Form Masuk -->
  <form id="formMasuk" class="authform" action="{{ url('/login') }}" method="POST" @if($tab!=='masuk') style="display:none;" @endif>
    @csrf
    <input type="hidden" name="_form" value="masuk">
    @if($tab==='masuk') @foreach($errors->all() as $e)<p class="ferr" role="alert">{{ $e }}</p>@endforeach @endif

    <div class="field">
      <span class="field__label">Email atau No. HP</span>
      <input type="text" name="identifier" placeholder="contoh@gmail.com" value="{{ $tab==='masuk' ? old('identifier') : '' }}" required>
    </div>

    <div class="field">
      <span class="field__label">Kata Sandi</span>
      <div style="position: relative; display: flex; align-items: center; width: 100%;">
        <input type="password" name="password" id="pwdCustomerMasuk" placeholder="Masukkan kata sandi" required style="width: 100%; padding-right: 2.5rem; box-sizing: border-box;">
        <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('pwdCustomerMasuk', this)" style="position: absolute; right: 10px; background: none; border: none; cursor: pointer; padding: 4px; color: #64748b; display: flex; align-items: center; z-index: 10;" aria-label="Lihat kata sandi">
          <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <svg class="eye-closed" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
            <line x1="2" x2="22" y1="2" y2="22"/>
          </svg>
        </button>
      </div>
    </div>

    <div class="field-row">
      <label class="checkbox"><input type="checkbox" name="remember" value="1"><span>Ingat saya</span></label>
      <a href="#" class="link">Lupa sandi?</a>
    </div>

    <button type="submit" class="btn btn-primary auth-submit">Masuk</button>
  </form>

  <!-- Form Daftar -->
  <form id="formDaftar" class="authform" action="{{ route('daftar') }}" method="POST" @if($tab!=='daftar') style="display:none;" @endif>
    @csrf
    <input type="hidden" name="_form" value="daftar">
    @if($tab==='daftar') @foreach($errors->all() as $e)<p class="ferr" role="alert">{{ $e }}</p>@endforeach @endif

    <div class="field">
      <span class="field__label">Nama Lengkap</span>
      <input type="text" name="name" placeholder="Nama Anda" value="{{ old('name') }}" required>
    </div>

    <div class="field">
      <span class="field__label">Email atau No. HP</span>
      <input type="text" name="identifier" placeholder="contoh@gmail.com" value="{{ $tab==='daftar' ? old('identifier') : '' }}" required>
    </div>

    <div class="field">
      <span class="field__label">Kata Sandi</span>
      <div style="position: relative; display: flex; align-items: center; width: 100%;">
        <input type="password" name="password" id="pwdCustomerDaftar" placeholder="Minimal 8 karakter" required minlength="8" style="width: 100%; padding-right: 2.5rem; box-sizing: border-box;">
        <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('pwdCustomerDaftar', this)" style="position: absolute; right: 10px; background: none; border: none; cursor: pointer; padding: 4px; color: #64748b; display: flex; align-items: center; z-index: 10;" aria-label="Lihat kata sandi">
          <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <svg class="eye-closed" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
            <line x1="2" x2="22" y1="2" y2="22"/>
          </svg>
        </button>
      </div>
    </div>

    <button type="submit" class="btn btn-primary auth-submit" style="margin-top:1rem">Daftar Akun</button>
  </form>

  <p class="authform__hint" style="margin-top: 1.5rem;">
    Bagian staf apotek? <a href="{{ route('admin.login') }}" class="link link--strong">Masuk Portal Staf &rarr;</a>
  </p>
</section>

<script>
  function switchTab(type) {
    const fMasuk = document.getElementById('formMasuk');
    const fDaftar = document.getElementById('formDaftar');
    const title = document.getElementById('authTitle');
    const btns = document.querySelectorAll('.authtabs-btn');

    if (type === 'masuk') {
      fMasuk.style.display = 'block';
      fDaftar.style.display = 'none';
      if (title) title.textContent = 'Masuk';
      btns[0].classList.add('is-active');
      btns[1].classList.remove('is-active');
    } else {
      fMasuk.style.display = 'none';
      fDaftar.style.display = 'block';
      if (title) title.textContent = 'Daftar Akun';
      btns[0].classList.remove('is-active');
      btns[1].classList.add('is-active');
    }
  }

  function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';

    const eyeOpen = btn.querySelector('.eye-open');
    const eyeClosed = btn.querySelector('.eye-closed');

    if (eyeOpen && eyeClosed) {
      eyeOpen.style.display = isPassword ? 'none' : 'block';
      eyeClosed.style.display = isPassword ? 'block' : 'none';
    }
  }
</script>
</body>
</html>