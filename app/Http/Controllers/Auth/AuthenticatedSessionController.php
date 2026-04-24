<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Proses Autentikasi
        $request->authenticate();

        // 2. Regenerasi Session untuk Keamanan
        $request->session()->regenerate();

        // 3. Ambil data user yang login
        $user = Auth::user();

        // 4. Logika Redirect Berdasarkan Role
        // Pastikan kolom 'role' di database berisi 'admin', 'petugas', atau 'siswa'
        if ($user && isset($user->role)) {
            $role = strtolower($user->role);

            if ($role === 'admin' || $role === 'petugas') {
                // Mengarahkan Admin ke route 'admin.dashboard' (Tampilan Ungu)
                return redirect()->intended(route('admin.dashboard'));
            }
        }

        // 5. Default Redirect (Untuk Siswa/User)
        // Mengarahkan ke route 'user.dashboard' (Tampilan yang sudah kita perbaiki)
        return redirect()->intended(route('user.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}