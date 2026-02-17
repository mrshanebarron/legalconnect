@extends('layouts.app')
@section('title', 'Advocate Dashboard')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-display font-bold text-gray-900">Advocate Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Welcome, Adv. Priya Sharma</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        @foreach([
            ['Active Cases',$stats['active_cases'],'text-legal-600'],
            ['Proposals Sent',$stats['proposals_sent'],'text-amber-600'],
            ['Win Rate',$stats['win_rate'],'text-emerald-600'],
            ['Earnings MTD',$stats['earnings_mtd'],'text-gray-900'],
            ['Profile Views',$stats['profile_views'],'text-blue-600'],
            ['Response Rate',$stats['response_rate'],'text-emerald-600'],
        ] as [$label,$val,$color])
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500">{{ $label }}</p>
            <p class="text-xl font-bold {{ $color }} mt-1">{{ $val }}</p>
        </div>
        @endforeach
    </div>
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Active Cases</h3>
            <div class="space-y-3">
                @foreach($activeCases as $c)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div><p class="text-sm font-medium text-gray-900">{{ $c['title'] }}</p><p class="text-xs text-gray-500">{{ $c['client'] }} &middot; Next: {{ $c['next_hearing'] }}</p></div>
                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-medium rounded-full">{{ ucfirst($c['status']) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Matching Cases <span class="text-xs text-gray-500 font-normal">— for you</span></h3>
            <div class="space-y-3">
                @foreach($newCases as $c)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <div><p class="text-sm font-medium text-gray-900">{{ $c['title'] }}</p><p class="text-xs text-gray-500">{{ $c['area'] }} &middot; {{ $c['budget'] }}</p></div>
                    <div class="text-right"><p class="text-sm font-bold text-legal-600">{{ $c['match'] }}%</p><p class="text-[10px] text-gray-500">match</p></div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('cases.index') }}" class="block mt-4 text-center text-sm text-legal-600 hover:text-legal-700 font-medium">View all cases →</a>
        </div>
    </div>
</div>
@endsection
