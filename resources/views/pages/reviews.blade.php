@extends('layouts.app')
@section('title', 'Reviews')
@section('content')
<div class="max-w-3xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-display font-bold text-gray-900">Pending Reviews</h1>
        <a href="{{ route('dashboard') }}" class="text-sm text-legal-600 hover:text-legal-700">&larr; Back to Dashboard</a>
    </div>

    {{-- Pending review --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-8">
        <div class="mb-4">
            <h3 class="text-sm font-semibold text-gray-900">Review your experience with Adv. Vikram Joshi</h3>
            <p class="text-xs text-gray-500 mt-1">Consumer Fraud — E-commerce Return &middot; Resolved Feb 10, 2026</p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-2">Overall Rating</label>
                <div class="flex gap-1">
                    @for($i=1; $i<=5; $i++)
                    <button class="w-8 h-8 rounded-lg {{ $i <= 4 ? 'bg-amber-100 text-amber-500' : 'bg-gray-100 text-gray-300' }} flex items-center justify-center hover:bg-amber-200 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </button>
                    @endfor
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                @foreach(['Communication','Knowledge','Value for Money'] as $cat)
                <div>
                    <label class="text-xs font-medium text-gray-600 block mb-1.5">{{ $cat }}</label>
                    <div class="flex gap-0.5">
                        @for($i=1; $i<=5; $i++)
                        <div class="w-6 h-6 rounded {{ $i <= 4 ? 'bg-legal-100 text-legal-500' : 'bg-gray-100 text-gray-300' }} flex items-center justify-center text-xs cursor-pointer hover:bg-legal-200">★</div>
                        @endfor
                    </div>
                </div>
                @endforeach
            </div>

            <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Your Review</label><textarea rows="3" placeholder="How was your experience working with this advocate?" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500 resize-none"></textarea></div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg transition-all">Submit Review</button>
                <button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-medium rounded-lg transition-all">Skip for Now</button>
            </div>
        </div>
    </div>

    {{-- Past reviews --}}
    <h2 class="text-base font-semibold text-gray-900 mb-4">Your Past Reviews</h2>
    <div class="space-y-3">
        @foreach([
            ['Adv. Rajesh Iyer','Property Inheritance Dispute','Jan 15, 2026','5','Excellent advocate. Very thorough in his research and kept me informed at every stage. Won the case in just 3 hearings.'],
            ['Adv. Priya Nair','GST Registration Issue','Dec 8, 2025','4','Knowledgeable about tax law. The case took longer than expected but the outcome was favorable. Good communication throughout.'],
        ] as [$name,$case,$date,$rating,$review])
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex items-start justify-between mb-2">
                <div><p class="text-sm font-medium text-gray-900">{{ $name }}</p><p class="text-xs text-gray-500">{{ $case }} &middot; {{ $date }}</p></div>
                <div class="flex gap-0.5">@for($i=1; $i<=$rating; $i++)<span class="text-amber-400 text-sm">★</span>@endfor</div>
            </div>
            <p class="text-sm text-gray-600">{{ $review }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection
