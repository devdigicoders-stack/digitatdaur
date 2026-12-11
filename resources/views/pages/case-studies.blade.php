@extends('layouts.app')

@section('title', 'Case Studies | Digital Daur')
@section('meta_description', 'See how Digital Daur structures SEO, paid advertising, and conversion optimization strategies for measurable business growth.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">Case Studies</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 max-w-3xl">Case Studies &amp; Growth Frameworks</h1>
        <p class="text-slate-600 mt-4 max-w-2xl text-base sm:text-lg">
            How we diagnose bottlenecks, restructure campaigns, and build sustainable acquisition systems.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="p-8 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-[#EC4813]">Framework 01 · Local &amp; Organic Search</span>
            <h2 class="text-2xl font-black text-slate-900">Turning Underperforming Websites Into Local Lead Engines</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                By fixing technical crawl issues, implementing LocalBusiness schema, optimizing Google Business Profiles, and aligning service pages with high-intent search queries, businesses build consistent inbound enquiries without relying solely on ad spend.
            </p>
        </div>

        <div class="p-8 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-[#EC4813]">Framework 02 · Paid Acquisition</span>
            <h2 class="text-2xl font-black text-slate-900">Reducing Wasted Ad Spend With Tighter Funnel Alignment</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                Pairing intent-segmented Google Search campaigns and creative-tested Meta Ads with dedicated, fast-loading landing pages ensures higher lead quality and clearer cost-per-acquisition tracking.
            </p>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('consultation') }}" class="inline-block bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-7 py-3.5 rounded-lg transition">
                Discuss Your Project
            </a>
        </div>
    </div>
</section>
@endsection
