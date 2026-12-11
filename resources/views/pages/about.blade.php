@extends('layouts.app')

@section('title', 'About Digital Daur | Your Digital Growth Partner')
@section('meta_description', 'Learn about Digital Daur, a dedicated digital marketing agency in Lucknow serving businesses across India and globally with SEO, paid ads, and web design.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">About Us</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 max-w-3xl">
            About Digital Daur — Your Digital Growth Partner
        </h1>
        <p class="text-slate-600 mt-4 max-w-2xl text-base sm:text-lg">
            We help businesses build credible brands, attract qualified organic and paid traffic, and convert visitors into long-term customers.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-5">
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900">Who We Are</h2>
            <p class="text-slate-600 leading-relaxed">
                Digital Daur is a full-service digital marketing agency headquartered in Lucknow, serving startups, small and medium businesses, e-commerce brands, and enterprises across India and international markets.
            </p>
            <p class="text-slate-600 leading-relaxed">
                Our focus is simple: combine technical rigor, creative storytelling, and performance marketing to deliver measurable business growth—without inflated promises or vanity metrics.
            </p>
            <div class="pt-2">
                <a href="{{ route('consultation') }}" class="inline-block bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-6 py-3 rounded-lg transition">
                    Book a Free Consultation
                </a>
            </div>
        </div>
        <div class="lg:col-span-6">
            <img src="{{ asset('images/about-meeting.jpg') }}" alt="Digital Daur Team" class="rounded-2xl border border-slate-200 w-full h-auto object-cover aspect-[4/3]">
        </div>
    </div>
</section>
@endsection
