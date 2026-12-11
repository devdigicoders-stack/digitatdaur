<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $blogs = (new BlogController)->getHomeBlogs(3);

    return view('welcome', compact('blogs'));
})->name('home');

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [PageController::class, 'serviceShow'])->name('services.show');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/case-studies', [PageController::class, 'caseStudies'])->name('case-studies');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/industries', [PageController::class, 'industries'])->name('industries');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/free-consultation', [PageController::class, 'consultation'])->name('consultation');
Route::get('/thank-you', [PageController::class, 'thankYou'])->name('thank-you');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{url}', [BlogController::class, 'show'])->name('blogs.show');

Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('disclaimer');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::post('/submit-lead', [LeadController::class, 'submit'])->name('lead.submit');
