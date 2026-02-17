@extends('layouts.app')
@section('title', 'Find Advocates')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-display font-bold text-gray-900">Find Advocates</h1>
            <p class="text-sm text-gray-500 mt-1">{{ count($advocates) }} advocates match your criteria</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-4 gap-6">
        {{-- Filters --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 h-fit sticky top-20">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Filters</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">City</label>
                    <select class="w-full mt-1.5 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-legal-500">
                        <option>All Cities</option>
                        @foreach($cities as $city)<option>{{ $city }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Practice Area</label>
                    <select class="w-full mt-1.5 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-legal-500">
                        <option>All Areas</option>
                        @foreach($areas as $area)<option>{{ $area }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Court Level</label>
                    <select class="w-full mt-1.5 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-legal-500">
                        <option>Any Court</option>
                        @foreach($courts as $court)<option>{{ $court }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Minimum Experience</label>
                    <select class="w-full mt-1.5 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-legal-500">
                        <option>Any</option>
                        <option>5+ years</option>
                        <option>10+ years</option>
                        <option>15+ years</option>
                        <option>20+ years</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Minimum Rating</label>
                    <select class="w-full mt-1.5 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-legal-500">
                        <option>Any</option>
                        <option>4.0+</option>
                        <option>4.5+</option>
                        <option>4.8+</option>
                    </select>
                </div>
                <button class="w-full px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-medium rounded-lg transition-all">Apply Filters</button>
            </div>
        </div>

        {{-- Results --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500">Sort by:</span>
                    <select class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-legal-500">
                        <option>Best Match</option>
                        <option>Highest Rated</option>
                        <option>Most Experienced</option>
                        <option>Most Cases Won</option>
                    </select>
                </div>
                <p class="text-sm text-legal-600 font-medium">Showing algorithm-matched results</p>
            </div>

            @foreach($advocates as $adv)
            <a href="{{ route('advocates.show', $adv['id']) }}" class="block bg-white rounded-xl border border-gray-200 hover:border-legal-300 hover:shadow-md p-6 transition-all group">
                <div class="flex gap-5">
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-legal-100 to-legal-200 flex items-center justify-center flex-shrink-0">
                        <span class="text-lg font-bold text-legal-700">{{ collect(explode(' ', $adv['name']))->map(fn($w) => substr($w, 0, 1))->filter(fn($l) => ctype_alpha($l))->implode('') }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-base font-semibold text-gray-900 group-hover:text-legal-700 transition-colors">{{ $adv['name'] }}</h3>
                                    @if($adv['verified'])
                                    <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">{{ $adv['city'] }}, {{ $adv['state'] }} &middot; {{ $adv['experience'] }} years experience</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span class="text-sm font-semibold text-gray-900">{{ $adv['rating'] }}</span>
                                    <span class="text-xs text-gray-500">({{ $adv['reviews'] }})</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">{{ $adv['cases_won'] }} cases won</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $adv['bio'] }}</p>
                        <div class="flex flex-wrap gap-2 mt-3">
                            @foreach($adv['practice'] as $p)
                            <span class="px-2 py-0.5 bg-legal-50 text-legal-700 text-xs rounded-full border border-legal-200">{{ $p }}</span>
                            @endforeach
                            <span class="px-2 py-0.5 bg-gray-50 text-gray-600 text-xs rounded-full border border-gray-200">{{ $adv['court_level'] }}</span>
                        </div>
                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100">
                            <span class="text-sm font-medium text-gray-900">{{ $adv['fee_range'] }}</span>
                            <span class="text-xs text-gray-500">{{ implode(', ', $adv['languages']) }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
