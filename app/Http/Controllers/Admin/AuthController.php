<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            $lastActivity = session('admin_last_activity');
            $isTimeout = $lastActivity && (now()->timestamp - $lastActivity) > \App\Http\Middleware\AdminInactivityTimeout::TIMEOUT_SECONDS;

            if ($request->has('relogin') || $request->has('logout') || $isTimeout) {
                $user = Auth::user();
                if ($user && $isTimeout) {
                    \App\Services\AuditLogger::log("Sesi admin {$user->email} berakhir otomatis karena tidak aktif selama 30 menit.");
                }
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $warning = $isTimeout ? 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 30 menit. Silakan login kembali.' : null;
                return view('admin.auth.login', compact('warning'));
            }

            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        if (Auth::attempt($data, (bool) $request->boolean('remember'))) {
            $request->session()->regenerate();
            session(['admin_last_activity' => now()->timestamp]);
            return redirect()->intended(route('admin.dashboard'));
        }
        return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }

    public function editPassword()
    {
        return view('admin.auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = $request->user();
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        \App\Services\AuditLogger::log("Admin {$user->email} berhasil mengubah kata sandi.");

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui!');
    }
}
