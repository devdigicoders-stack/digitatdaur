@extends('layouts.app')

@section('title', 'Digital Marketing Services | Digital Daur')
@section('meta_description', 'Explore all 15 digital marketing services offered by Digital Daur: SEO, Local SEO, Google Ads, Meta Ads, Social Media Marketing, Website Design, Content, and Lead Generation.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">Services</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 max-w-3xl">
            Digital Marketing Services Built for Measurable Growth
        </h1>
        <p class="text-slate-600 mt-4 max-w-2xl text-base sm:text-lg">
            From search engine visibility to paid acquisition and conversion-focused web design, we offer end-to-end digital marketing solutions tailored to your business.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
                <a href="{{ route('services.show', $service['slug']) }}"
                    class="group bg-white border border-slate-200 hover:border-[#EC4813]/50 rounded-xl p-6 transition shadow-xs hover:shadow-md flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-lg bg-orange-50 text-[#EC4813] flex items-center justify-center text-xl">
                                <i class="bi {{ $service['icon'] }}"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $service['category'] }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900 group-hover:text-[#EC4813] transition">
                            {{ $service['title'] }}
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $service['hero_subtitle'] }}
                        </p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#EC4813]">
                        <span>View Service Details</span>
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-slate-900 text-white text-center">
    <div class="max-w-3xl mx-auto px-4 space-y-5">
        <h2 class="text-2xl sm:text-3xl font-black">Not Sure Which Service Fits Your Goals?</h2>
        <p class="text-slate-300 text-sm sm:text-base">Book a free consultation and our strategists will recommend the right channel mix for your budget.</p>
        <a href="{{ route('consultation') }}" class="inline-block bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-7 py-3.5 rounded-lg transition">
            Get Free Consultation
        </a>
    </div>
</section>
@endsection
