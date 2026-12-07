<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /** route name => fichier de vue (pour lastmod) */
    private const PAGES = [
        'home' => 'home',
        // 'legal' => 'legal',
    ];

    public function __invoke(): Response{
        $xml = Cache::remember('sitemap.xml', now()->addHours(6), function () {
            $urls = collect(self::PAGES)->map(fn ($view, $route) => [
                'loc'     => route($route),
                'lastmod' => Carbon::createFromTimestamp(
                    max(
                        filemtime(resource_path("views/{$view}.blade.php")),
                        filemtime(resource_path('views/layouts/app.blade.php')),
                    )
                )->toDateString(),
            ]);
            return view('sitemap', compact('urls'))->render();
        });
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}