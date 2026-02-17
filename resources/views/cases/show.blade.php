@extends('layouts.app')
@section('title', $case['title'])
@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">
    <a href="{{ route('cases.index') }}" class="text-sm text-legal-600 hover:text-legal-700 mb-4 inline-flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>Back to cases
    </a>
    @php $uc = ['high'=>'red','medium'=>'amber','low'=>'gray'][$case['urgency']]; @endphp
    <div class="mt-4 grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-2">
                    <h1 class="text-xl font-display font-bold text-gray-900">{{ $case['title'] }}</h1>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $uc }}-50 text-{{ $uc }}-700">{{ ucfirst($case['urgency']) }}</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $case['description'] }}</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach([['Area',$case['area']],['Court',$case['court']],['City',$case['city']],['Budget',$case['budget']]] as [$l,$v])
                    <div><p class="text-xs text-gray-500">{{ $l }}</p><p class="text-sm font-medium text-gray-900 mt-0.5">{{ $v }}</p></div>
                    @endforeach
                </div>
            </div>
            {{-- Proposals --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Proposals ({{ count($proposals) }})</h3>
                <div class="space-y-4">
                    @foreach($proposals as $p)
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $p['advocate'] }}</p>
                                <p class="text-xs text-gray-500">{{ $p['city'] }} &middot; {{ $p['experience'] }}y exp &middot; {{ $p['rating'] }} rating</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-legal-700">{{ $p['fee'] }}</p>
                                <p class="text-[10px] text-gray-500">{{ $p['time'] }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600">{{ $p['message'] }}</p>
                        <div class="flex gap-2 mt-3">
                            <button class="px-3 py-1.5 bg-legal-600 text-white text-xs font-medium rounded-lg hover:bg-legal-700 transition-all">Accept</button>
                            <button class="px-3 py-1.5 bg-white text-gray-700 text-xs font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-all">Message</button>
                            <button class="px-3 py-1.5 bg-white text-gray-700 text-xs font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-all">View Profile</button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit sticky top-20">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Case Summary</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Status</span><span class="text-emerald-600 font-medium">{{ str_replace('_',' ',ucfirst($case['status'])) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Proposals</span><span class="font-medium text-gray-900">{{ $case['proposals'] }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Posted</span><span class="text-gray-900">{{ $case['posted'] }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Budget</span><span class="font-medium text-gray-900">{{ $case['budget'] }}</span></div>
            </div>
            <div class="mt-6 p-3 bg-legal-50 rounded-lg border border-legal-100">
                <p class="text-xs text-legal-800 font-medium">Match Quality</p>
                <p class="text-xs text-legal-600 mt-1">3 of {{ $case['proposals'] }} advocates match all criteria (city + area + court level)</p>
            </div>
        </div>
    </div>
</div>
@endsection
