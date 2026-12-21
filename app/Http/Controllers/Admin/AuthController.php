<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir login administrator.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Memvalidasi kredensial, memastikan akun memiliki hak admin, lalu membuat sesi login yang aman.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi email, kata sandi, dan pilihan ingat saya.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        // Samakan format email dengan proses pembuatan akun pada AdminUserSeeder.
        $email = strtolower(trim($credentials['email']));

        if (Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
            'is_admin' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $request->user()->forceFill([
                'current_session_id' => $request->session()->getId(),
            ])->save();

            return redirect()->intended(route('admin.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi tidak sesuai, atau akun tidak memiliki akses admin.',
        ]);
    }

    /**
     * Mengakhiri sesi administrator, membatalkan sesi lama, dan memperbarui token CSRF.
     *
     * @param  Request  $request  Permintaan HTTP yang membawa sesi login aktif.
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user && hash_equals((string) $user->current_session_id, (string) $request->session()->getId())) {
            $user->forceFill(['current_session_id' => null])->save();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari dashboard.');
    }
}
