@php $tab = old('_form', 'masuk'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &amp; Daftar — Bintan Medika</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        body {
            background-color: #eef4ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1e293b;
        }
        .navbar {
            background-color: #ffffff;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .navbar__brand {
            font-weight: 700;
            font-size: 18px;
            color: #0f172a;
            text-decoration: none;
        }
        .navbar__links {
            display: flex;
            gap: 22px;
        }
        .navbar__links a {
            text-decoration: none;
            color: #1d4ed8;
            font-weight: 500;
            font-size: 14px;
            padding-bottom: 2px;
        }
        .navbar__links a.is-active {
            font-weight: 700;
            border-bottom: 2px solid #1d4ed8;
        }
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 410px;
            padding: 36px 32px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
        }
        .card__title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #0f172a;
        }
        .card__subtitle {
            text-align: center;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
        }
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f8fafc;
            outline: none;
            transition: border-color 0.2s, background-color 0.2s;
        }
        .form-control:focus {
            border-color: #1d63ed;
            background-color: #ffffff;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
        }
        .btn-submit {
            width: 100%;
            padding: 11px;
            background-color: #1d63ed;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: background-color 0.2s;
        }
        .btn-submit:hover {
            background-color: #1e40af;
        }
        .card__footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #94a3b8;
        }
        .card__footer a {
            color: #1d63ed;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('etalase') }}" class="navbar__brand">Bintan Medika</a>
        <div class="navbar__links">
            <a href="javascript:void(0)" id="navMasuk" class="{{ $tab === 'masuk' ? 'is-active' : '' }}" onclick="switchTab('masuk')">Masuk</a>
            <a href="javascript:void(0)" id="navDaftar" class="{{ $tab === 'daftar' ? 'is-active' : '' }}" onclick="switchTab('daftar')">Daftar</a>
        </div>
    </nav>

    <div class="main-container">
        <div class="card">
            <h1 class="card__title" id="authTitle">{{ $tab === 'daftar' ? 'Daftar Akun' : 'Masuk' }}</h1>
            <p class="card__subtitle">Apotek &amp; Toko Sehat Bintan Medika</p>

            <!-- Form Masuk -->
            <form id="formMasuk" action="{{ route('login') }}" method="POST" @if($tab !== 'masuk') style="display:none;" @endif>
                @csrf
                <input type="hidden" name="_form" value="masuk">

                @if($tab === 'masuk' && $errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <div class="form-group">
                    <label class="form-label">Email atau No. HP</label>
                    <input type="text" name="identifier" class="form-control" placeholder="contoh@gmail.com atau 0812..." value="{{ $tab === 'masuk' ? old('identifier') : '' }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="pwdMasuk" class="form-control" placeholder="••••••••" style="padding-right: 40px;" required>
                        <button type="button" class="toggle-password" onclick="togglePwd('pwdMasuk')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>
            </form>

            <!-- Form Daftar Akun -->
            <form id="formDaftar" action="{{ route('daftar') }}" method="POST" @if($tab !== 'daftar') style="display:none;" @endif>
                @csrf
                <input type="hidden" name="_form" value="daftar">

                @if($tab === 'daftar' && $errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email atau No. HP</label>
                    <input type="text" name="identifier" class="form-control" placeholder="contoh@gmail.com atau 0812..." value="{{ $tab === 'daftar' ? old('identifier') : '' }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="pwdDaftar" class="form-control" placeholder="Minimal 8 karakter" minlength="8" style="padding-right: 40px;" required>
                        <button type="button" class="toggle-password" onclick="togglePwd('pwdDaftar')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Akun</button>
            </form>

            <div class="card__footer">
                Staf apotek? <a href="{{ route('admin.login') }}">Portal Staf &rarr;</a>
            </div>
        </div>
    </div>

    <script>
        function switchTab(type) {
            const fMasuk = document.getElementById('formMasuk');
            const fDaftar = document.getElementById('formDaftar');
            const title = document.getElementById('authTitle');
            const navMasuk = document.getElementById('navMasuk');
            const navDaftar = document.getElementById('navDaftar');

            if (type === 'masuk') {
                fMasuk.style.display = 'block';
                fDaftar.style.display = 'none';
                title.textContent = 'Masuk';
                navMasuk.classList.add('is-active');
                navDaftar.classList.remove('is-active');
            } else {
                fMasuk.style.display = 'none';
                fDaftar.style.display = 'block';
                title.textContent = 'Daftar Akun';
                navMasuk.classList.remove('is-active');
                navDaftar.classList.add('is-active');
            }
        }

        function togglePwd(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>