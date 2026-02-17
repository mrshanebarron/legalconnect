@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-display font-bold text-gray-900 mb-6">Admin Dashboard</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        @foreach([['Advocates',$stats['total_advocates'],'legal'],['Litigants',$stats['total_litigants'],'blue'],['Active Cases',$stats['active_cases'],'emerald'],['Revenue MTD',$stats['revenue_mtd'],'amber'],['Disputes',$stats['disputes'],'red'],['Pending Verify',$stats['pending_verifications'],'orange']] as [$l,$v,$c])
        <div class="bg-white rounded-xl border border-gray-200 p-4"><p class="text-xs text-gray-500">{{ $l }}</p><p class="text-xl font-bold text-{{ $c }}-600 mt-1">{{ $v }}</p></div>
        @endforeach
    </div>
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Pending Verifications</h3>
            @foreach([['Adv. Vikram Joshi','Mumbai','Applied 2 days ago'],['Adv. Sneha Gupta','Delhi','Applied 3 days ago'],['Adv. Rahul Tiwari','Bangalore','Applied 5 days ago']] as [$n,$c,$t])
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg mb-2"><div><p class="text-sm font-medium text-gray-900">{{ $n }}</p><p class="text-xs text-gray-500">{{ $c }} &middot; {{ $t }}</p></div><div class="flex gap-2"><button class="px-2 py-1 bg-emerald-50 text-emerald-700 text-xs rounded-lg">Approve</button><button class="px-2 py-1 bg-red-50 text-red-700 text-xs rounded-lg">Reject</button></div></div>
            @endforeach
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Recent Disputes</h3>
            @foreach([['Fee disagreement — Case #1842','Medium','Feb 14'],['Advocate responsiveness — Case #1756','Low','Feb 12'],['Quality of service — Case #1698','High','Feb 10']] as [$d,$s,$t])
            @php $dc = ['High'=>'red','Medium'=>'amber','Low'=>'gray'][$s]; @endphp
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg mb-2"><div><p class="text-sm font-medium text-gray-900">{{ $d }}</p><p class="text-xs text-gray-500">{{ $t }}</p></div><span class="px-2 py-0.5 bg-{{ $dc }}-50 text-{{ $dc }}-700 text-xs rounded-full">{{ $s }}</span></div>
            @endforeach
        </div>
    </div>
</div>
@endsection
