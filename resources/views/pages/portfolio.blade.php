@extends('layouts.app')

@section('title', 'Our Portfolio | Digital Daur')
@section('meta_description', 'Explore how Digital Daur approaches SEO, performance marketing, social media, and conversion-focused website design.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">Portfolio</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 max-w-3xl">Our Portfolio</h1>
        <p class="text-slate-600 mt-4 max-w-2xl text-base sm:text-lg">
            Selected digital marketing, SEO, and web design capabilities delivered for growing brands.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            ['img' => 'images/project-1.jpg', 'title' => 'Technical SEO & Organic Growth', 'cat' => 'SEO & Content'],
            ['img' => 'images/project-2.jpg', 'title' => 'Performance Lead Generation Funnel', 'cat' => 'Google & Meta Ads'],
            ['img' => 'images/project-3.jpg', 'title' => 'Conversion-Focused Business Website', 'cat' => 'Website Design'],
            ['img' => 'images/project-4.jpg', 'title' => 'Local Search & GBP Optimization', 'cat' => 'Local SEO'],
            ['img' => 'images/project-5.jpg', 'title' => 'Social Media & Reels Strategy', 'cat' => 'Social Media'],
            ['img' => 'images/project-6.jpg', 'title' => 'E-commerce Acquisition & Retention', 'cat' => 'E-commerce'],
        ] as $item)
            <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}" class="w-full aspect-[16/10] object-cover" loading="lazy">
                <div class="p-5 space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#EC4813]">{{ $item['cat'] }}</span>
                    <h2 class="font-bold text-slate-900">{{ $item['title'] }}</h2>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
