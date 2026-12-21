<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $activeSessionId = (string) $user?->current_session_id;
        $requestSessionId = (string) $request->session()->getId();

        if (! $user || $activeSessionId === '' || ! hash_equals($activeSessionId, $requestSessionId)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Sesi Anda berakhir karena akun ini login dari perangkat lain.');
        }

        return $next($request);
    }
}
