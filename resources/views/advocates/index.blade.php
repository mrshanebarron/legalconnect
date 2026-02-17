@extends('layouts.app')
@section('title', 'All Advocates')
@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-display font-bold text-gray-900 mb-6">All Advocates</h1>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($advocates as $adv)
        <a href="{{ route('advocates.show', $adv['id']) }}" class="block bg-white rounded-xl border border-gray-200 hover:border-legal-300 hover:shadow-md p-5 transition-all group">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-legal-100 to-legal-200 flex items-center justify-center">
                    <span class="font-bold text-legal-700">{{ collect(explode(' ', $adv['name']))->map(fn($w) => substr($w, 0, 1))->filter(fn($l) => ctype_alpha($l))->implode('') }}</span>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 group-hover:text-legal-700 transition-colors">{{ $adv['name'] }}</h3>
                    <p class="text-xs text-gray-500">{{ $adv['city'] }} &middot; {{ $adv['experience'] }}y exp</p>
                </div>
            </div>
            <div class="flex items-center gap-1 mb-2">
                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="text-sm font-medium text-gray-900">{{ $adv['rating'] }}</span>
                <span class="text-xs text-gray-500">({{ $adv['reviews'] }} reviews)</span>
            </div>
            <div class="flex flex-wrap gap-1.5 mb-3">
                @foreach($adv['practice'] as $p)
                <span class="px-2 py-0.5 bg-legal-50 text-legal-700 text-[10px] rounded-full">{{ $p }}</span>
                @endforeach
            </div>
            <div class="flex justify-between text-xs text-gray-500 pt-3 border-t border-gray-100">
                <span>{{ $adv['court_level'] }}</span>
                <span>{{ $adv['fee_range'] }}</span>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
