@extends('layouts.app')
@section('title', $advocate['name'])
@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">
    <a href="{{ route('advocates.search') }}" class="text-sm text-legal-600 hover:text-legal-700 mb-4 inline-flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to search
    </a>

    <div class="grid lg:grid-cols-3 gap-6 mt-4">
        {{-- Profile --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex gap-5">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-legal-100 to-legal-200 flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl font-bold text-legal-700">{{ collect(explode(' ', $advocate['name']))->map(fn($w) => substr($w, 0, 1))->filter(fn($l) => ctype_alpha($l))->implode('') }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl font-display font-bold text-gray-900">{{ $advocate['name'] }}</h1>
                            @if($advocate['verified'])
                            <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 mt-1">{{ $advocate['city'] }}, {{ $advocate['state'] }} &middot; {{ $advocate['court_level'] }} &middot; {{ $advocate['experience'] }} years</p>
                        <div class="flex items-center gap-4 mt-2">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-sm font-semibold">{{ $advocate['rating'] }}</span>
                                <span class="text-xs text-gray-500">({{ $advocate['reviews'] }} reviews)</span>
                            </div>
                            <span class="text-sm text-emerald-600 font-medium">{{ $advocate['cases_won'] }} cases won</span>
                        </div>
                    </div>
                </div>
                <p class="text-sm text-gray-600 mt-4 leading-relaxed">{{ $advocate['bio'] }}</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach($advocate['practice'] as $p)
                    <span class="px-3 py-1 bg-legal-50 text-legal-700 text-xs rounded-full border border-legal-200 font-medium">{{ $p }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Recent Cases --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Notable Cases</h3>
                <div class="space-y-3">
                    @foreach($recentCases as $case)
                    <div class="p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $case['title'] }}</p>
                            <p class="text-xs text-gray-500">{{ $case['court'] }} &middot; {{ $case['year'] }}</p>
                        </div>
                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-medium rounded-full">{{ $case['result'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Reviews --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Client Reviews</h3>
                <div class="space-y-4">
                    @foreach($reviews as $r)
                    <div class="pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="flex items-center gap-2 mb-1">
                            <div class="flex gap-0.5">@for($i=0;$i<$r['rating'];$i++)<svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                            <span class="text-xs text-gray-500">{{ $r['author'] }} &middot; {{ $r['date'] }}</span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $r['text'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 p-6 sticky top-20">
                <p class="text-sm font-semibold text-gray-900 mb-1">Consultation Fee</p>
                <p class="text-2xl font-bold text-legal-700">{{ $advocate['fee_range'] }}</p>
                <button class="w-full mt-4 px-4 py-2.5 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg transition-all">Send Case Details</button>
                <button class="w-full mt-2 px-4 py-2.5 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg border border-gray-200 transition-all">Schedule Consultation</button>

                <div class="mt-6 pt-4 border-t border-gray-100 space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Bar Council ID</span><span class="text-gray-900 font-mono text-xs">{{ $advocate['bar_council'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Languages</span><span class="text-gray-900">{{ implode(', ', $advocate['languages']) }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Court Level</span><span class="text-gray-900">{{ $advocate['court_level'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Response Time</span><span class="text-emerald-600">Within 2 hours</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
