@extends('layouts.app')

@section('title', $service['meta_title'])
@section('meta_description', $service['meta_description'])
@section('meta_keywords', $service['meta_keywords'])

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "Service",
      "name": "{{ addslashes($service['title']) }}",
      "description": "{{ addslashes($service['meta_description']) }}",
      "provider": {
        "@@id": "{{ url('/') }}#organization"
      },
      "areaServed": ["IN", "Global"],
      "url": "{{ url()->current() }}"
    },
    {
      "@@type": "BreadcrumbList",
      "itemListElement": [
        { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
        { "@@type": "ListItem", "position": 2, "name": "Services", "item": "{{ route('services.index') }}" },
        { "@@type": "ListItem", "position": 3, "name": "{{ addslashes($service['title']) }}", "item": "{{ url()->current() }}" }
      ]
    }
    @if(!empty($service['faqs']))
    ,{
      "@@type": "FAQPage",
      "mainEntity": [
        @foreach($service['faqs'] as $faq)
        {
          "@@type": "Question",
          "name": "{{ addslashes($faq['q']) }}",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "{{ addslashes($faq['a']) }}"
          }
        }@if(!$loop->last),@endif
        @endforeach
      ]
    }
    @endif
  ]
}
</script>
@endpush

@section('content')
{{-- HERO SECTION --}}
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-5" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('services.index') }}" class="hover:text-[#EC4813]">Services</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">{{ $service['short_title'] }}</span>
        </nav>

        <div class="max-w-3xl space-y-5">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#EC4813] bg-orange-50 border border-orange-200 px-3 py-1 rounded-md">
                <i class="bi {{ $service['icon'] }}"></i>
                <span>{{ $service['category'] }}</span>
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 leading-tight">
                {{ $service['hero_headline'] }}
            </h1>
            <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                {{ $service['hero_subtitle'] }}
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('consultation') }}?service={{ urlencode($service['title']) }}"
                    class="bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-7 py-3.5 rounded-lg transition">
                    Request a Quote
                </a>
                <a href="https://wa.me/919198483820?text={{ urlencode('Hello Digital Daur, I am interested in ' . $service['title']) }}" target="_blank" rel="noopener noreferrer"
                    class="bg-white hover:bg-slate-100 text-slate-900 border border-slate-300 font-semibold px-7 py-3.5 rounded-lg transition">
                    <i class="bi bi-whatsapp text-[#25D366] me-1.5"></i>Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

{{-- INTRO & WHY IT MATTERS --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10">
        <div class="space-y-3">
            <h2 class="text-2xl font-black text-slate-900">Overview</h2>
            <p class="text-slate-600 leading-relaxed">{{ $service['intro'] }}</p>
        </div>
        <div class="space-y-3 bg-slate-50 border border-slate-200 rounded-xl p-6">
            <h2 class="text-2xl font-black text-slate-900">Why This Service Matters</h2>
            <p class="text-slate-600 leading-relaxed">{{ $service['why_it_matters'] }}</p>
        </div>
    </div>
</section>

{{-- STRATEGY & WORKING PROCESS --}}
<section class="py-16 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mb-8">Our Strategy &amp; Working Process</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($service['process'] as $index => $step)
                <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-2.5">
                    <span class="text-xl font-black text-[#EC4813]">0{{ $index + 1 }}</span>
                    <h3 class="font-bold text-slate-900">{{ $step['title'] }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- BENEFITS & DELIVERABLES --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10">
        <div class="space-y-4">
            <h2 class="text-2xl font-black text-slate-900">Key Benefits</h2>
            <ul class="space-y-3">
                @foreach($service['benefits'] as $benefit)
                    <li class="flex items-start gap-2.5 text-slate-700 text-sm">
                        <i class="bi bi-check-circle-fill text-[#EC4813] mt-0.5"></i>
                        <span>{{ $benefit }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="space-y-4">
            <h2 class="text-2xl font-black text-slate-900">What You Get (Deliverables)</h2>
            <ul class="space-y-3">
                @foreach($service['deliverables'] as $deliverable)
                    <li class="flex items-start gap-2.5 text-slate-700 text-sm">
                        <i class="bi bi-box-seam text-[#EC4813] mt-0.5"></i>
                        <span>{{ $deliverable }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- INDUSTRIES WE SERVE --}}
<section class="py-12 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-black text-slate-900 mb-4">Industries We Serve</h2>
        <div class="flex flex-wrap gap-2.5">
            @foreach($service['industries'] as $ind)
                <span class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-sm font-semibold text-slate-700">{{ $ind }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQS --}}
@if(!empty($service['faqs']))
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mb-6">Frequently Asked Questions</h2>
        <div class="space-y-4">
            @foreach($service['faqs'] as $faq)
                <details class="bg-slate-50 border border-slate-200 rounded-xl p-5 group">
                    <summary class="font-bold text-slate-900 cursor-pointer flex items-center justify-between list-none">
                        <span>{{ $faq['q'] }}</span>
                        <i class="bi bi-chevron-down text-slate-400 group-open:rotate-180 transition"></i>
                    </summary>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- RELATED SERVICES --}}
@if(!empty($relatedServices))
<section class="py-14 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-black text-slate-900 mb-6">Related Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedServices as $rel)
                <a href="{{ route('services.show', $rel['slug']) }}" class="bg-white border border-slate-200 hover:border-[#EC4813]/50 rounded-xl p-6 transition">
                    <h3 class="font-bold text-slate-900 mb-2">{{ $rel['title'] }}</h3>
                    <p class="text-xs text-slate-600 mb-3">{{ $rel['hero_subtitle'] }}</p>
                    <span class="text-xs font-bold text-[#EC4813]">Explore Service →</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ENQUIRY CTA --}}
<section class="py-16 bg-slate-900 text-white text-center">
    <div class="max-w-3xl mx-auto px-4 space-y-5">
        <h2 class="text-2xl sm:text-3xl font-black">Ready to Get Started With {{ $service['short_title'] }}?</h2>
        <p class="text-slate-300 text-sm sm:text-base">Talk to our digital marketing strategists for a tailored plan and quote.</p>
        <a href="{{ route('consultation') }}?service={{ urlencode($service['title']) }}" class="inline-block bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-7 py-3.5 rounded-lg transition">
            Get Free Consultation
        </a>
    </div>
</section>
@endsection
