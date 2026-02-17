@extends('layouts.app')
@section('title', 'About Us')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <h1 class="font-display text-4xl font-bold text-gray-900">Making Justice Accessible</h1>
        <p class="text-gray-500 mt-3 max-w-2xl mx-auto">LegalConnect bridges the gap between those who need legal help and the advocates best equipped to provide it.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-12 mb-20">
        <div>
            <h2 class="font-display text-2xl font-bold text-gray-900 mb-4">The Problem</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">India has over 1.7 million registered advocates, yet millions of citizens struggle to find the right legal representation. The process is opaque — word of mouth, uncertain fees, no way to verify credentials, and no accountability for service quality.</p>
            <p class="text-sm text-gray-600 leading-relaxed">For advocates, building a practice means relying on referral networks. New advocates and those in smaller cities often struggle to find clients, despite being well-qualified.</p>
        </div>
        <div>
            <h2 class="font-display text-2xl font-bold text-gray-900 mb-4">Our Solution</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">LegalConnect is an intelligent matching platform that connects litigants with advocates based on practice area, location, court level, budget, and verified track record.</p>
            <p class="text-sm text-gray-600 leading-relaxed">Every advocate is Bar Council verified. Fees are transparent. Payments are escrow-protected. And reviews are from real clients with verified engagements.</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="bg-legal-600 rounded-2xl p-10 grid grid-cols-2 md:grid-cols-4 gap-8 text-center mb-20">
        @foreach([['12,400+','Verified Advocates'],['48,000+','Cases Resolved'],['180+','Cities Covered'],['94%','Satisfaction Rate']] as [$val,$label])
        <div><p class="text-3xl font-bold text-white">{{ $val }}</p><p class="text-sm text-legal-200 mt-1">{{ $label }}</p></div>
        @endforeach
    </div>

    {{-- Team --}}
    <div class="text-center mb-10">
        <h2 class="font-display text-2xl font-bold text-gray-900">Leadership Team</h2>
        <p class="text-sm text-gray-500 mt-2">A team united by the belief that justice should be accessible to all.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-8 mb-20">
        @foreach([
            ['Arun Krishnamurthy','Co-Founder & CEO','Former partner at Khaitan & Co. 18 years in corporate law. Built LegalConnect to solve the access gap he witnessed across India.'],
            ['Meera Rajput','Co-Founder & CTO','Ex-Flipkart engineering lead. Built India-scale matching systems. Passionate about using technology to solve real social problems.'],
            ['Justice (Retd.) P.K. Sharma','Advisory Board Chair','Former High Court Justice with 30 years on the bench. Ensures LegalConnect maintains the highest ethical standards.'],
        ] as [$name,$role,$bio])
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <div class="w-16 h-16 bg-legal-100 rounded-full flex items-center justify-center text-legal-600 font-bold text-xl mb-4">{{ collect(explode(' ', $name))->map(fn($w) => $w[0])->take(2)->join('') }}</div>
            <h3 class="text-base font-semibold text-gray-900">{{ $name }}</h3>
            <p class="text-xs text-legal-600 font-medium mb-3">{{ $role }}</p>
            <p class="text-sm text-gray-500 leading-relaxed">{{ $bio }}</p>
        </div>
        @endforeach
    </div>

    {{-- Mission --}}
    <div class="bg-gray-50 rounded-2xl p-10 text-center">
        <h2 class="font-display text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
        <p class="text-gray-600 max-w-2xl mx-auto leading-relaxed">To make quality legal representation accessible, transparent, and accountable across India — starting with the cities and expanding to every district court in the country.</p>
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('register') }}" class="px-6 py-2.5 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg transition-all">Find an Advocate</a>
            <a href="{{ route('register.advocate') }}" class="px-6 py-2.5 bg-white border border-gray-200 hover:border-gray-300 text-gray-700 text-sm font-semibold rounded-lg transition-all">Join as Advocate</a>
        </div>
    </div>
</div>
@endsection
