@extends('layouts.app')
@section('title', 'LegalConnect — Find the Right Advocate')

@section('content')
{{-- Hero --}}
<section class="relative bg-gradient-to-br from-gray-900 via-legal-950 to-gray-900 overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%239C92AC%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
    <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-28">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-legal-500/10 border border-legal-500/20 text-legal-300 text-xs font-medium mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-legal-400 animate-pulse"></span>
                Trusted by {{ $stats['advocates'] }} advocates across India
            </div>
            <h1 class="font-display text-4xl md:text-6xl font-bold text-white leading-tight">
                Find the right advocate.<br>
                <span class="text-legal-400">Matched to your case.</span>
            </h1>
            <p class="mt-6 text-lg text-gray-400 leading-relaxed max-w-xl">
                India's intelligent legal marketplace. Match with verified advocates by city, practice area, court level, and experience — not just a directory, a matching engine.
            </p>

            {{-- Search Box --}}
            <div class="mt-10 bg-white rounded-xl p-4 shadow-2xl shadow-black/20 max-w-2xl">
                <form action="{{ route('advocates.search') }}" class="grid md:grid-cols-4 gap-3">
                    <div>
                        <label class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">City</label>
                        <select class="w-full mt-1 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-legal-500">
                            <option>All Cities</option>
                            @foreach($cities as $city)<option>{{ $city }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Practice Area</label>
                        <select class="w-full mt-1 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-legal-500">
                            <option>All Areas</option>
                            @foreach($practiceAreas as $area)<option>{{ $area }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Court Level</label>
                        <select class="w-full mt-1 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-legal-500">
                            <option>Any Court</option>
                            <option>Supreme Court</option>
                            <option>High Court</option>
                            <option>District Court</option>
                            <option>Tribunal</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <a href="{{ route('advocates.search') }}" class="w-full px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg text-center transition-all">
                            Search
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        @foreach([
            [$stats['advocates'], 'Verified Advocates'],
            [$stats['cases_resolved'], 'Cases Resolved'],
            [$stats['cities'], 'Cities Covered'],
            [$stats['success_rate'], 'Success Rate'],
        ] as [$val, $label])
        <div>
            <p class="text-3xl font-bold text-gray-900">{{ $val }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $label }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- How It Works --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto text-center mb-16">
        <h2 class="font-display text-3xl font-bold text-gray-900">How it works</h2>
        <p class="mt-3 text-gray-500 max-w-xl mx-auto">Three steps to find the right advocate for your case</p>
    </div>
    <div class="max-w-5xl mx-auto grid md:grid-cols-3 gap-10">
        @foreach([
            ['01', 'Post Your Case', 'Describe your legal matter, select the practice area, court level, and your budget range. Our system categorizes and matches instantly.', 'text-legal-600'],
            ['02', 'Receive Proposals', 'Matched advocates review your case and send proposals with their approach, timeline, and fees. Compare and shortlist.', 'text-amber-600'],
            ['03', 'Hire & Collaborate', 'Choose the best advocate, pay securely through the platform, and track your case progress through your dashboard.', 'text-emerald-600'],
        ] as [$num, $title, $desc, $color])
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-gray-50 border border-gray-200 flex items-center justify-center mx-auto mb-5">
                <span class="text-xl font-display font-bold {{ $color }}">{{ $num }}</span>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $title }}</h3>
            <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- Practice Areas --}}
<section class="py-20 px-6 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl font-bold text-gray-900">All areas of practice</h2>
            <p class="mt-3 text-gray-500">Advocates across every legal specialty</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @php
                $areaIcons = ['Criminal Law'=>'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z','Civil Law'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4','Family Law'=>'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z','Corporate Law'=>'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','Tax Law'=>'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z','Property Law'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6','Labour Law'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z','Consumer Law'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z','Intellectual Property'=>'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z','Constitutional Law'=>'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3','Banking Law'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z','Cyber Law'=>'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'];
            @endphp
            @foreach($practiceAreas as $area)
            <a href="{{ route('advocates.search') }}" class="flex flex-col items-center gap-2 p-4 bg-white rounded-xl border border-gray-200 hover:border-legal-300 hover:shadow-sm transition-all group">
                <svg class="w-6 h-6 text-gray-400 group-hover:text-legal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $areaIcons[$area] ?? 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' }}"/></svg>
                <span class="text-xs font-medium text-gray-700 group-hover:text-legal-700 text-center">{{ $area }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Trust --}}
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-8">
        @foreach([
            ['Bar Council Verified', 'Every advocate is verified against Bar Council of India records. Identity, enrollment, and standing confirmed.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            ['Secure Payments', 'Escrow-protected payments. Your money is held safely until milestones are met and you confirm satisfaction.', 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
            ['Real Reviews', 'Ratings and reviews from verified clients only. No fake testimonials — real feedback from real outcomes.', 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
        ] as [$title, $desc, $icon])
        <div class="p-6 bg-white rounded-xl border border-gray-200">
            <svg class="w-8 h-8 text-legal-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/></svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $title }}</h3>
            <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 bg-legal-600">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="font-display text-3xl md:text-4xl font-bold text-white">Need legal help?</h2>
        <p class="mt-4 text-legal-200 max-w-xl mx-auto">Post your case for free and receive proposals from matched advocates within hours.</p>
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('cases.create') }}" class="px-8 py-3.5 bg-white hover:bg-gray-50 text-legal-700 font-semibold rounded-xl transition-all">Post a Case — Free</a>
            <a href="{{ route('advocates.search') }}" class="px-8 py-3.5 bg-legal-700 hover:bg-legal-800 text-white font-medium rounded-xl border border-legal-500 transition-all">Browse Advocates</a>
        </div>
    </div>
</section>
@endsection
