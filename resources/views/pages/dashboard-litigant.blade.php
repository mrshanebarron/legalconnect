@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-display font-bold text-gray-900">My Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Welcome back, Rahul</p>
        </div>
        <a href="{{ route('cases.create') }}" class="px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-medium rounded-lg transition-all">+ Post New Case</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-4">My Cases</h3>
        <div class="space-y-3">
            @foreach($myCases as $c)
            @php $sc = ['open'=>'emerald','in_progress'=>'blue','resolved'=>'gray'][$c['status']]; @endphp
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $c['title'] }}</p>
                    <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-{{ $sc }}-50 text-{{ $sc }}-700 font-medium">{{ str_replace('_',' ',ucfirst($c['status'])) }}</span>
                        @if(isset($c['proposals']))<span>{{ $c['proposals'] }} proposals</span>@endif
                        @if(isset($c['advocate']))<span>Advocate: {{ $c['advocate'] }}</span>@endif
                        @if(isset($c['next_hearing']))<span>Next: {{ $c['next_hearing'] }}</span>@endif
                    </div>
                </div>
                <button class="px-3 py-1.5 bg-white text-gray-700 text-xs font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-all">View</button>
            </div>
            @endforeach
        </div>
    </div>
    <div class="grid md:grid-cols-3 gap-4">
        <a href="{{ route('proposals') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:border-legal-300 transition-all"><p class="text-sm font-semibold text-gray-900">Active Proposals</p><p class="text-2xl font-bold text-legal-600 mt-1">4</p></a>
        <a href="{{ route('messages') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:border-legal-300 transition-all"><p class="text-sm font-semibold text-gray-900">Messages</p><p class="text-2xl font-bold text-amber-600 mt-1">2 unread</p></a>
        <a href="{{ route('reviews') }}" class="bg-white rounded-xl border border-gray-200 p-5 hover:border-legal-300 transition-all"><p class="text-sm font-semibold text-gray-900">Pending Reviews</p><p class="text-2xl font-bold text-emerald-600 mt-1">1</p></a>
    </div>
</div>
@endsection
