<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\View\View;

/**
 * Landing marketing — placeholder untuk tim desain.
 * Alur pesan customer tetap lewat route home (/) setelah scan QR.
 */
class LandingController extends Controller
{
    public function index(): View
    {
        $seo = (new SeoService())->set(
            title: 'Ayam Bakarin! — Landing (Preview)',
            description: 'Halaman landing contoh untuk pengujian. Tim desain akan mengganti tampilan ini.',
        );

        return view('frontend.landing.index', compact('seo'));
    }
}
