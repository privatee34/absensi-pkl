<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Sesi kamu telah berakhir. Silakan masuk kembali.');
        }

        if (! in_array($request->user()->role, $roles)) {
            if ($request->user()->isParticipant()) {
                return redirect()->route('peserta.beranda')->with('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
            } elseif ($request->user()->isAdmin()) {
                return redirect()->route('admin.beranda')->with('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
            } elseif ($request->user()->isSupervisor()) {
                return redirect()->route('pembimbing.beranda')->with('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
            }
            abort(403, 'Akses Tidak Diizinkan');
        }

        if ($request->user()->status !== 'active') {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Akun kamu saat ini tidak aktif. Silakan hubungi admin.');
        }

        return $next($request);
    }
}
