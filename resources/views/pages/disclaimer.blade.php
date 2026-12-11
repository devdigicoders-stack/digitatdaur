@extends('layouts.app')

@section('title', 'Disclaimer | Digital Daur')
@section('meta_description', 'Read the official disclaimer for Digital Daur digital marketing agency services and website content.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900">Disclaimer</h1>
        <p class="text-sm text-slate-500 mt-2">Last updated: {{ date('F Y') }}</p>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 text-slate-700 text-sm leading-relaxed">
        <p>
            The information provided on DigitalDaur.com is for general informational and business purposes only. While Digital Daur strives to keep all information accurate and up to date, we make no representations or warranties of any kind regarding completeness, accuracy, or reliability.
        </p>
        <p>
            Digital marketing outcomes—including search engine rankings, organic traffic, ad impressions, and lead volume—depend on multiple external factors such as search engine algorithm updates, market competition, seasonality, and client budget. Digital Daur does not guarantee specific ranking positions or fixed financial returns.
        </p>
        <p>
            For questions regarding this disclaimer, please contact us at <a href="mailto:info@digitaldaur.com" class="text-[#EC4813] underline">info@digitaldaur.com</a>.
        </p>
    </div>
</section>
@endsection
