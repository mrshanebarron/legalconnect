@extends('layouts.app')
@section('title', 'How It Works')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <h1 class="font-display text-4xl font-bold text-gray-900">How LegalConnect Works</h1>
        <p class="text-gray-500 mt-3 max-w-2xl mx-auto">From posting your case to resolution — a transparent process designed to protect both litigants and advocates.</p>
    </div>

    {{-- For Litigants --}}
    <div class="mb-20">
        <h2 class="text-sm font-bold text-legal-600 uppercase tracking-wider mb-8 text-center">For Litigants</h2>
        <div class="grid md:grid-cols-4 gap-6">
            @foreach([
                ['1','Post Your Case','Describe your legal matter, select the practice area, court level, budget range, and urgency. Your case is visible only to verified advocates.','bg-legal-50 text-legal-700'],
                ['2','Receive Proposals','Matching advocates send proposals with their approach, timeline, and fee structure. Our algorithm ensures you see the most relevant advocates first.','bg-blue-50 text-blue-700'],
                ['3','Compare & Hire','Review advocate profiles, read verified reviews from past clients, compare fees, and schedule consultations. Choose the best fit for your case.','bg-emerald-50 text-emerald-700'],
                ['4','Secure Resolution','Payment is held in escrow until milestones are met. Track case progress, communicate securely, and leave a review when your case concludes.','bg-amber-50 text-amber-700'],
            ] as [$num,$title,$desc,$colors])
            <div class="relative">
                <div class="w-10 h-10 rounded-full {{ $colors }} flex items-center justify-center text-lg font-bold mb-4">{{ $num }}</div>
                <h3 class="text-base font-semibold text-gray-900 mb-2">{{ $title }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- For Advocates --}}
    <div class="mb-20">
        <h2 class="text-sm font-bold text-legal-600 uppercase tracking-wider mb-8 text-center">For Advocates</h2>
        <div class="grid md:grid-cols-4 gap-6">
            @foreach([
                ['1','Create Profile','Register with your Bar Council ID, practice areas, court levels, and experience. Complete verification to earn the trusted badge.','bg-legal-50 text-legal-700'],
                ['2','Get Matched','Our algorithm matches your expertise with relevant cases. Receive notifications for new cases in your areas of practice and city.','bg-blue-50 text-blue-700'],
                ['3','Send Proposals','Review case details and send proposals to litigants. Include your approach, estimated timeline, fee breakdown, and past similar cases.','bg-emerald-50 text-emerald-700'],
                ['4','Win & Deliver','Get hired, deliver results, and build your reputation. Escrow protects your fees, and positive reviews attract more clients.','bg-amber-50 text-amber-700'],
            ] as [$num,$title,$desc,$colors])
            <div class="relative">
                <div class="w-10 h-10 rounded-full {{ $colors }} flex items-center justify-center text-lg font-bold mb-4">{{ $num }}</div>
                <h3 class="text-base font-semibold text-gray-900 mb-2">{{ $title }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Trust & Safety --}}
    <div class="bg-gray-900 rounded-2xl p-10 text-center">
        <h2 class="font-display text-2xl font-bold text-white mb-4">Trust & Safety at Every Step</h2>
        <div class="grid md:grid-cols-3 gap-8 mt-8">
            @foreach([
                ['Bar Council Verified','Every advocate on LegalConnect is verified against the Bar Council of India registry. Unverified profiles cannot receive cases.'],
                ['Secure Escrow','Payments are held in escrow and released only when agreed milestones are met. Both parties are protected throughout the engagement.'],
                ['Dispute Resolution','Our dedicated team handles disputes fairly. If a litigant or advocate raises an issue, we investigate and mediate to a fair resolution.'],
            ] as [$title,$desc])
            <div>
                <h3 class="text-base font-semibold text-white mb-2">{{ $title }}</h3>
                <p class="text-sm text-gray-400 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <div class="text-center mt-12">
        <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-legal-600 hover:bg-legal-700 text-white font-semibold rounded-lg transition-all">Get Started Free</a>
        <p class="text-sm text-gray-500 mt-3">No credit card required. Free tier includes 1 case posting per month.</p>
    </div>
</div>
@endsection
