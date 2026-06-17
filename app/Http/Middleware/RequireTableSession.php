<?php

namespace App\Http\Middleware;

use App\Support\OrderingGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Wajibkan sesi pemesanan aktif (setelah scan QR + onboarding).
 */
class RequireTableSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! OrderingGate::isEnabled()) {
            return $next($request);
        }

        if (! session('ordering_started') || ! OrderingGate::sessionTable()) {
            return redirect()->route('home')
                ->with('error', 'Silakan scan QR code di meja Anda untuk memulai pesanan.');
        }

        return $next($request);
    }
}
