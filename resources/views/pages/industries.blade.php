@extends('layouts.app')

@section('title', 'Industries We Serve | Digital Daur')
@section('meta_description', 'Digital Daur provides tailored digital marketing strategies for startups, SMEs, local businesses, e-commerce, healthcare, real estate, education, and corporate brands.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">Industries</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 max-w-3xl">Industries We Serve</h1>
        <p class="text-slate-600 mt-4 max-w-2xl text-base sm:text-lg">
            Every industry has its own buyer journey. We tailor our SEO, advertising, and content strategies to match how your customers search and buy.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($industries as $industry)
            <div class="p-6 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                <div class="w-11 h-11 rounded-lg bg-white border border-slate-200 text-[#EC4813] flex items-center justify-center text-xl">
                    <i class="bi {{ $industry['icon'] }}"></i>
                </div>
                <h2 class="text-lg font-bold text-slate-900">{{ $industry['name'] }}</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $industry['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
