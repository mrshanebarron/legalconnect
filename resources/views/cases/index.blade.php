@extends('layouts.app')
@section('title', 'Browse Cases')
@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-display font-bold text-gray-900">Open Cases</h1>
            <p class="text-sm text-gray-500 mt-1">{{ count($cases) }} cases seeking advocates</p>
        </div>
        <a href="{{ route('cases.create') }}" class="px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-medium rounded-lg transition-all">+ Post a Case</a>
    </div>
    <div class="space-y-3">
        @foreach($cases as $case)
        @php $urgencyColors = ['high'=>'red','medium'=>'amber','low'=>'gray']; $uc = $urgencyColors[$case['urgency']]; @endphp
        @php $statusColors = ['open'=>'emerald','in_review'=>'amber']; $sc = $statusColors[$case['status']]; @endphp
        <a href="{{ route('cases.show', $case['id']) }}" class="block bg-white rounded-xl border border-gray-200 hover:border-legal-300 hover:shadow-md p-5 transition-all group">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="text-base font-semibold text-gray-900 group-hover:text-legal-700 transition-colors">{{ $case['title'] }}</h3>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-{{ $uc }}-50 text-{{ $uc }}-700 border border-{{ $uc }}-200">{{ ucfirst($case['urgency']) }} urgency</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-2">{{ $case['description'] }}</p>
                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                        <span class="px-2 py-0.5 bg-legal-50 text-legal-700 rounded-full">{{ $case['area'] }}</span>
                        <span>{{ $case['court'] }}</span>
                        <span>{{ $case['city'] }}</span>
                        <span>&middot;</span>
                        <span>{{ $case['posted'] }}</span>
                    </div>
                </div>
                <div class="text-right ml-6 flex-shrink-0">
                    <p class="text-sm font-semibold text-gray-900">{{ $case['budget'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $case['proposals'] }} proposals</p>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-{{ $sc }}-50 text-{{ $sc }}-700 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-{{ $sc }}-500"></span>{{ str_replace('_',' ',ucfirst($case['status'])) }}
                    </span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
