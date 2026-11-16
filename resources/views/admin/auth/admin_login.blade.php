<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Staf &amp; Admin — Bintan Medika</title>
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
      <span class="brand__tag" style="display:block">Panel staf</span>
    </span>
  </div>

  <h2 class="auth-title" style="margin-top:1.2rem">panel admin</h2>
  <p class="auth-sub">Gunakan akun staf apoteker Anda.</p>

  <form id="formAdminLogin" class="authform" action="{{ route('admin.login.post') }}" method="POST">
    @csrf
    @foreach($errors->all() as $e)<p class="ferr" role="alert">{{ $e }}</p>@endforeach
    
    <div class="field">
      <span class="field__label">ID karyawan atau email</span>
      <input type="text" name="identifier" placeholder="admin@bintanmedika.com" value="{{ old('identifier') }}" required>
    </div>

    <div class="field">
      <span class="field__label">Kata Sandi</span>
      <div style="position: relative; display: flex; align-items: center; width: 100%;">
        <input type="password" name="password" id="pwdAdminInput" placeholder="Masukkan kata sandi" required style="width: 100%; padding-right: 2.5rem; box-sizing: border-box;">
        
        <button type="button" id="toggleAdminPwd" class="btn-toggle-eye" onclick="toggleAdminPassword()" style="position: absolute; right: 10px; background: none; border: none; cursor: pointer; padding: 4px; color: #64748b; display: flex; align-items: center; z-index: 10;" aria-label="Lihat kata sandi">
          <svg id="eyeAdminOpen" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <svg id="eyeAdminClosed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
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
      <a href="#" class="link">Bantuan akses</a>
    </div>

    <button type="submit" class="btn btn-primary auth-submit">Masuk</button>
    <p class="authform__hint">Bukan staf? <a href="{{ route('login') }}" class="link link--strong">portal pembeli</a></p>
  </form>
</section>

<script>
  function toggleAdminPassword() {
    const input = document.getElementById('pwdAdminInput');
    const eyeOpen = document.getElementById('eyeAdminOpen');
    const eyeClosed = document.getElementById('eyeAdminClosed');
    
    if (!input) return;

    const isPwd = input.type === 'password';
    input.type = isPwd ? 'text' : 'password';

    if (eyeOpen && eyeClosed) {
      eyeOpen.style.display = isPwd ? 'none' : 'block';
      eyeClosed.style.display = isPwd ? 'block' : 'none';
    }
  }
</script>
</body>
</html>