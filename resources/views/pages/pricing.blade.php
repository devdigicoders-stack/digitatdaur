@extends('layouts.app')

@section('title', 'Digital Marketing Packages & Pricing | Digital Daur')
@section('meta_description', 'Explore flexible digital marketing packages from Digital Daur. Request a custom quote for SEO, Google Ads, Social Media Marketing, and Website Design.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">Packages</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 max-w-3xl">Digital Marketing Packages</h1>
        <p class="text-slate-600 mt-4 max-w-2xl text-base sm:text-lg">
            Transparent, scope-based retainers tailored to your business stage and growth goals.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        @foreach([
            [
                'name' => 'Starter Growth',
                'desc' => 'Ideal for local businesses and startups building their initial online presence.',
                'features' => ['Local SEO & Google Business Profile', 'On-Page SEO Setup', 'Social Media Management (Core)', 'Monthly Performance Report'],
                'highlight' => false,
            ],
            [
                'name' => 'Business Scale',
                'desc' => 'Designed for growing SMEs seeking consistent leads through SEO and paid ads.',
                'features' => ['Full Technical & On-Page SEO', 'Google Ads or Meta Ads Management', 'Landing Page Optimization', 'Content & Reels Support', 'Bi-Weekly Strategy Check-ins'],
                'highlight' => true,
            ],
            [
                'name' => 'Enterprise Custom',
                'desc' => 'Comprehensive multi-channel growth for e-commerce and established brands.',
                'features' => ['Multi-Channel SEO & Content', 'Google Shopping & Meta Catalog Ads', 'Email & WhatsApp Automation', 'Dedicated Account Strategist', 'Custom Analytics Dashboard'],
                'highlight' => false,
            ],
        ] as $pkg)
            <div class="bg-white rounded-2xl p-8 border {{ $pkg['highlight'] ? 'border-[#EC4813] ring-1 ring-[#EC4813]/20 shadow-md' : 'border-slate-200' }} flex flex-col justify-between">
                <div class="space-y-4">
                    @if($pkg['highlight'])
                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-orange-50 text-[#EC4813] px-3 py-1 rounded-md">Most Popular</span>
                    @endif
                    <h2 class="text-xl font-black text-slate-900">{{ $pkg['name'] }}</h2>
                    <p class="text-sm text-slate-600">{{ $pkg['desc'] }}</p>
                    <div class="pt-2 pb-4 border-b border-slate-100">
                        <span class="text-2xl font-black text-slate-900">Custom Quote</span>
                        <span class="text-xs text-slate-500 block">Tailored to your scope &amp; channels</span>
                    </div>
                    <ul class="space-y-2.5 text-sm text-slate-700 pt-2">
                        @foreach($pkg['features'] as $feat)
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check2-circle text-[#EC4813] mt-0.5"></i>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="pt-8">
                    <a href="{{ route('consultation') }}?package={{ urlencode($pkg['name']) }}"
                        class="block text-center w-full py-3 rounded-lg font-semibold text-sm transition {{ $pkg['highlight'] ? 'bg-[#EC4813] hover:bg-[#d13b0b] text-white' : 'bg-slate-900 hover:bg-slate-800 text-white' }}">
                        Request a Quote
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
