<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showAdminLogin()
    {
        return view('admin.auth.admin_login');
    }

    public function login(Request $r)
    {
        $c = $r->validate(['identifier' => 'required|string', 'password' => 'required|string']);
        if (!Auth::attempt(['identifier' => trim($c['identifier']), 'password' => $c['password'], 'role' => 'pembeli'], $r->boolean('remember'))) {
            return back()->withErrors(['identifier' => 'Email/No. HP atau kata sandi salah.'])->onlyInput('identifier');
        }
        $r->session()->regenerate();
        return redirect()->intended(route('etalase'));
    }

    public function adminLogin(Request $r)
    {
        $c = $r->validate(['identifier' => 'required|string', 'password' => 'required|string']);
        if (!Auth::attempt(['identifier' => trim($c['identifier']), 'password' => $c['password'], 'role' => 'admin'], $r->boolean('remember'))) {
            return back()->withErrors(['identifier' => 'Akun staf atau kata sandi salah.'])->onlyInput('identifier');
        }
        $r->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    public function register(Request $r)
    {
        // rapikan input: huruf kecil, tanpa spasi/strip (No. HP "0812-3456 789" -> "08123456789")
        $r->merge(['identifier' => preg_replace('/[\s\-]/', '', strtolower(trim((string) $r->input('identifier'))))]);
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'identifier' => ['required', 'string', 'max:100', 'unique:users,identifier', function ($attr, $v, $fail) {
                $email = filter_var($v, FILTER_VALIDATE_EMAIL);
                if (!$email && !preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $v)) {
                    return $fail('Isi dengan email yang valid (misalnya nama@gmail.com) atau No. HP (misalnya 08123456789).');
                }
                if ($email && str_ends_with($v, '@bintanmedika.com')) {
                    return $fail('Email @bintanmedika.com khusus staf apotek. Gunakan email pribadi, misalnya Gmail.');
                }
            }],
            'password' => 'required|string|min:8',
        ]);
        $u = User::create(['name' => trim($d['name']), 'identifier' => $d['identifier'], 'password' => $d['password'], 'role' => 'pembeli']);
        Auth::login($u);
        $r->session()->regenerate();
        return redirect()->route('etalase')->with('ok', 'Akun dibuat. Selamat datang!');
    }

    public function logout(Request $r)
    {
        $wasAdmin = $r->user()?->isAdmin();
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route($wasAdmin ? 'admin.login' : 'login');
    }
}
