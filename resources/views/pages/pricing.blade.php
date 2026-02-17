@extends('layouts.app')
@section('title', 'Pricing')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <h1 class="font-display text-4xl font-bold text-gray-900">Simple, Transparent Pricing</h1>
        <p class="text-gray-500 mt-3">For litigants and advocates. No hidden fees.</p>
    </div>

    {{-- Litigant Pricing --}}
    <h2 class="text-sm font-bold text-legal-600 uppercase tracking-wider mb-6 text-center">For Litigants</h2>
    <div class="grid md:grid-cols-3 gap-6 mb-16">
        @foreach([
            ['Free','0','Post 1 case/month, receive up to 3 proposals, basic advocate profiles, email support',false],
            ['Pro','999','Unlimited cases, unlimited proposals, advanced advocate matching, priority support, escrow payments',true],
            ['Enterprise','Custom','Organization accounts, bulk case management, dedicated account manager, API access, SLA guarantee',false],
        ] as [$name,$price,$features,$popular])
        <div class="bg-white border {{ $popular ? 'border-legal-300 ring-2 ring-legal-100' : 'border-gray-200' }} rounded-xl p-8 relative">
            @if($popular)<span class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-0.5 bg-legal-600 text-white text-xs font-semibold rounded-full">Most Popular</span>@endif
            <h3 class="text-lg font-semibold text-gray-900">{{ $name }}</h3>
            <div class="mt-4 mb-6">
                @if($price === 'Custom')
                    <span class="text-3xl font-bold text-gray-900">Custom</span>
                @else
                    <span class="text-3xl font-bold text-gray-900">{{ $price === '0' ? 'Free' : '₹'.$price }}</span>
                    @if($price !== '0')<span class="text-sm text-gray-500">/month</span>@endif
                @endif
            </div>
            <ul class="space-y-3 text-sm text-gray-600 mb-8">
                @foreach(explode(', ', $features) as $f)
                <li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ $f }}</li>
                @endforeach
            </ul>
            <a href="{{ route('register') }}" class="block text-center py-2.5 rounded-lg text-sm font-semibold transition-all {{ $popular ? 'bg-legal-600 hover:bg-legal-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">{{ $price === 'Custom' ? 'Contact Sales' : 'Get Started' }}</a>
        </div>
        @endforeach
    </div>

    {{-- Advocate Pricing --}}
    <h2 class="text-sm font-bold text-legal-600 uppercase tracking-wider mb-6 text-center">For Advocates</h2>
    <div class="grid md:grid-cols-3 gap-6 mb-16">
        @foreach([
            ['Starter','0','5 proposals/month, basic profile, case notifications, 10% platform fee on earnings',false],
            ['Professional','1,499','Unlimited proposals, verified badge, priority matching, 5% platform fee, analytics dashboard',true],
            ['Firm','4,999','Multiple advocate seats, firm branding, bulk proposals, 3% platform fee, API access, dedicated support',false],
        ] as [$name,$price,$features,$popular])
        <div class="bg-white border {{ $popular ? 'border-legal-300 ring-2 ring-legal-100' : 'border-gray-200' }} rounded-xl p-8 relative">
            @if($popular)<span class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-0.5 bg-legal-600 text-white text-xs font-semibold rounded-full">Most Popular</span>@endif
            <h3 class="text-lg font-semibold text-gray-900">{{ $name }}</h3>
            <div class="mt-4 mb-6">
                @if($price === '0')
                    <span class="text-3xl font-bold text-gray-900">Free</span>
                @else
                    <span class="text-3xl font-bold text-gray-900">₹{{ $price }}</span><span class="text-sm text-gray-500">/month</span>
                @endif
            </div>
            <ul class="space-y-3 text-sm text-gray-600 mb-8">
                @foreach(explode(', ', $features) as $f)
                <li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ $f }}</li>
                @endforeach
            </ul>
            <a href="{{ route('register.advocate') }}" class="block text-center py-2.5 rounded-lg text-sm font-semibold transition-all {{ $popular ? 'bg-legal-600 hover:bg-legal-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">{{ $name === 'Firm' ? 'Contact Sales' : 'Start Free' }}</a>
        </div>
        @endforeach
    </div>

    {{-- FAQ --}}
    <div class="max-w-2xl mx-auto" x-data="{ open: null }">
        <h2 class="font-display text-2xl font-bold text-gray-900 text-center mb-8">Frequently Asked Questions</h2>
        @foreach([
            ['How does the escrow system work?','When a litigant hires an advocate, the agreed fee is held securely by LegalConnect. Funds are released to the advocate only when pre-agreed milestones are completed and the litigant confirms satisfaction. This protects both parties.'],
            ['Is Bar Council verification mandatory?','Yes. Every advocate must provide a valid Bar Council of India registration number. We verify this against the BCI registry before activating the advocate profile. Unverified advocates cannot receive case proposals.'],
            ['Can I cancel my subscription?','Yes. You can downgrade or cancel at any time. If you cancel mid-billing cycle, you retain access until the end of the paid period. No refunds for partial months.'],
            ['What happens if there is a dispute?','Our dispute resolution team reviews all evidence from both parties. We aim to resolve disputes within 7 business days. If mediation fails, we follow the arbitration process outlined in our Terms of Service.'],
        ] as $i => [$q,$a])
        <div class="border-b border-gray-200">
            <button @click="open === {{ $i }} ? open = null : open = {{ $i }}" class="flex items-center justify-between w-full py-4 text-left">
                <span class="text-sm font-medium text-gray-900">{{ $q }}</span>
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open === {{ $i }} && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open === {{ $i }}" x-cloak x-collapse class="pb-4"><p class="text-sm text-gray-500 leading-relaxed">{{ $a }}</p></div>
        </div>
        @endforeach
    </div>
</div>
@endsection
