@extends('layouts.app')

@section('title', 'Get Free Consultation & SEO Audit | Digital Daur')
@section('meta_description', 'Book a free digital marketing consultation or request a Free SEO Audit from Digital Daur. Get actionable growth recommendations for your business.')

@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs font-bold uppercase tracking-wider text-[#EC4813]">Free Strategy Call &amp; SEO Audit</span>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 mt-2">Get Your Free Consultation</h1>
        <p class="text-slate-600 mt-3 max-w-2xl mx-auto">
            Share your business details below. Our digital marketing strategists will review your website and goals and connect with you.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8">
            <form id="consultationForm" class="space-y-4">
                <input type="hidden" name="form_type" value="Free Consultation & SEO Audit">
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
                        <label class="block text-xs font-bold text-slate-700 mb-1">Business Email</label>
                        <input type="email" name="email" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Company / Website</label>
                        <input type="text" name="company" placeholder="e.g. yourwebsite.com" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Primary Service Needed</label>
                    <select name="service" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">
                        <option value="Free SEO Audit">Free SEO Audit</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc['title'] }}" {{ request('service') === $svc['title'] ? 'selected' : '' }}>{{ $svc['title'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tell Us About Your Goals</label>
                    <textarea name="message" rows="3" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#EC4813]">{{ request('package') ? 'Interested in ' . request('package') . ' package.' : '' }}</textarea>
                </div>
                <button type="submit" class="w-full bg-[#EC4813] hover:bg-[#d13b0b] text-white font-semibold py-3.5 rounded-lg transition cursor-pointer">
                    Request Free Consultation
                </button>
                <p id="consultationError" class="hidden text-xs text-red-600 font-semibold"></p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('consultationForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const form = e.target;
    const errorEl = document.getElementById('consultationError');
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
