@extends('layouts.app')

@section('title', 'Thank You | Digital Daur')
@section('meta_description', 'Thank you for contacting Digital Daur. Our digital marketing team will get back to you shortly.')

@section('content')
<section class="py-24 bg-white">
    <div class="max-w-xl mx-auto px-4 text-center space-y-5">
        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-3xl">
            <i class="bi bi-check-lg"></i>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900">Thank You for Reaching Out!</h1>
        <p class="text-slate-600 leading-relaxed">
            Your enquiry has been received. One of our digital marketing strategists will contact you shortly.
        </p>
        <div class="pt-4 flex flex-wrap justify-center gap-4">
            <a href="{{ route('home') }}" class="bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-6 py-3 rounded-lg transition">
                Back to Home
            </a>
            <a href="{{ route('services.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-900 font-semibold px-6 py-3 rounded-lg transition">
                Explore Services
            </a>
        </div>
    </div>
</section>
@endsection
