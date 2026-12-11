<?php

namespace App\Http\Controllers;

use App\Services\AgencyData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SitemapController extends Controller
{
    private string $apiEndpoint = 'https://thedigicoders.com/api/blogs?location=digitaldaur';

    /**
     * Generate dynamic sitemap.xml with all agency pages, services, and blog URLs.
     */
    public function index()
    {
        $today = date('Y-m-d');

        $urls = [
            ['loc' => route('home'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('services.index'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('portfolio'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('case-studies'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('pricing'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('industries'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('contact'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('consultation'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => route('blogs.index'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('privacy-policy'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => route('terms'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => route('disclaimer'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
        ];

        foreach (AgencyData::services() as $service) {
            $urls[] = [
                'loc' => route('services.show', ['slug' => $service['slug']]),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        // Fetch Dynamic Blogs from API
        try {
            $response = Http::timeout(8)->get($this->apiEndpoint);
            if ($response->successful()) {
                $blogs = $response->json();
                if (is_array($blogs)) {
                    foreach ($blogs as $blog) {
                        $slug = $blog['url'] ?? $blog['id'] ?? null;
                        if ($slug) {
                            $lastmod = ! empty($blog['date']) ? date('Y-m-d', strtotime($blog['date'])) : $today;
                            $urls[] = [
                                'loc' => route('blogs.show', ['url' => $slug]),
                                'lastmod' => $lastmod,
                                'changefreq' => 'weekly',
                                'priority' => '0.7',
                            ];
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Sitemap Blog API Exception: '.$e->getMessage());
        }

        return response()->view('sitemap', compact('urls'))
            ->header('Content-Type', 'text/xml; charset=utf-8');
    }

    /**
     * Generate dynamic robots.txt content.
     */
    public function robots()
    {
        $sitemapUrl = route('sitemap');

        $content = "User-agent: *\n";
        $content .= "Allow: /\n\n";
        $content .= "Sitemap: {$sitemapUrl}\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
