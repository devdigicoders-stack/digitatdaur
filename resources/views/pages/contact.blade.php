@extends('layouts.app')

@section('title', 'Contact Us | Digital Daur')
@section('meta_description', 'Get in touch with Digital Daur for digital marketing services, SEO audits, Google Ads, Social Media Marketing, and website design.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#EC4813]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-semibold">Contact Us</span>
        </nav>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900">Contact Digital Daur</h1>
        <p class="text-slate-600 mt-3 max-w-2xl">
            Have a question or ready to discuss your digital marketing goals? Reach out to our team.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-5 space-y-6">
            <h2 class="text-2xl font-black text-slate-900">Office &amp; Direct Contact</h2>
            <div class="space-y-4 text-sm text-slate-700">
                <div class="flex items-start gap-3">
                    <i class="bi bi-geo-alt-fill text-[#EC4813] text-lg mt-0.5"></i>
                    <div>
                        <strong class="block text-slate-900">Address</strong>
                        <span>Lucknow, UP, India</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <i class="bi bi-telephone-fill text-[#EC4813] text-lg mt-0.5"></i>
                    <div>
                        <strong class="block text-slate-900">Phone</strong>
                        <a href="tel:+919198483820" class="block hover:text-[#EC4813]">+91 91984 83820</a>
                        <a href="tel:+916394296293" class="block hover:text-[#EC4813]">+91 63942 96293</a>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <i class="bi bi-envelope-fill text-[#EC4813] text-lg mt-0.5"></i>
                    <div>
                        <strong class="block text-slate-900">Email</strong>
                        <a href="mailto:info@digitaldaur.com" class="hover:text-[#EC4813]">info@digitaldaur.com</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bg-slate-50 border border-slate-200 rounded-2xl p-8">
            <h2 class="text-xl font-black text-slate-900 mb-5">Send Us a Message</h2>
            <form id="contactPageForm" class="space-y-4">
                <input type="hidden" name="form_type" value="Contact Page Enquiry">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="name" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number *</label>
                        <input type="tel" name="phone" required pattern="[6-9][0-9]{9}" maxlength="10" placeholder="10-digit mobile" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                        <input type="email" name="email" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Service Interested In</label>
                        <select name="service" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                            <option value="">Select a Service</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc['title'] }}">{{ $svc['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Details</label>
                    <textarea name="message" rows="4" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]"></textarea>
                </div>
                <button type="submit" class="bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold px-7 py-3 rounded-lg transition cursor-pointer">
                    Send Enquiry
                </button>
                <p id="contactFormError" class="hidden text-xs text-red-600 font-semibold"></p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('contactPageForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const form = e.target;
    const errorEl = document.getElementById('contactFormError');
    errorEl.classList.add('hidden');
    const data = Object.fromEntries(new FormData(form).entries());
    data.page_url = window.location.href;

    try {
        const res = await fetch('{{ route('lead.submit') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(data),
        });
        const json = await res.json();
        if (res.ok && json.success) {
            window.location.href = json.redirect_url || '{{ route('thank-you') }}';
        } else {
            errorEl.textContent = json.message || 'Please check your details and try again.';
            errorEl.classList.remove('hidden');
        }
    } catch (err) {
        errorEl.textContent = 'Something went wrong. Please try again.';
        errorEl.classList.remove('hidden');
    }
});
</script>
@endpush
