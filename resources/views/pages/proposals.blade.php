@extends('layouts.app')
@section('title', 'Proposals')
@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-display font-bold text-gray-900">Active Proposals</h1>
        <a href="{{ route('dashboard') }}" class="text-sm text-legal-600 hover:text-legal-700">&larr; Back to Dashboard</a>
    </div>

    <div class="space-y-4">
        @foreach([
            ['Property Inheritance Dispute — Patna','Adv. Rajesh Iyer','Mumbai','4.8','Criminal & Property Law','₹15,000 - ₹25,000','I have handled 12+ property inheritance cases in Bihar courts. My approach would involve filing a partition suit under Section 4 of the Partition Act...','2 days ago','pending'],
            ['Wrongful Termination Case — IT Company','Adv. Sneha Gupta','Delhi','4.9','Labour & Employment Law','₹20,000 - ₹30,000','With 8 years of labour law experience and multiple successful EPFO and labour court cases, I recommend we file under the Industrial Disputes Act...','3 days ago','pending'],
            ['Consumer Fraud — E-commerce Return','Adv. Vikram Joshi','Bangalore','4.6','Consumer Law','₹5,000 - ₹8,000','This is a straightforward consumer forum case. I will file a complaint under the Consumer Protection Act 2019 within the district forum...','4 days ago','shortlisted'],
            ['GST Registration Challenge','Adv. Priya Nair','Chennai','4.7','Tax Law','₹12,000 - ₹18,000','I have handled 20+ GST-related cases including registration challenges. The approach would be to file a writ petition at the High Court...','5 days ago','rejected'],
        ] as [$case,$name,$city,$rating,$area,$fee,$approach,$time,$status])
        @php $sc = ['pending'=>['amber','Pending'],'shortlisted'=>['emerald','Shortlisted'],'rejected'=>['red','Rejected']][$status]; @endphp
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">{{ $case }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Proposal from <span class="font-medium text-gray-700">{{ $name }}</span> &middot; {{ $city }} &middot; ★ {{ $rating }}</p>
                </div>
                <span class="px-2.5 py-0.5 bg-{{ $sc[0] }}-50 text-{{ $sc[0] }}-700 text-xs font-medium rounded-full">{{ $sc[1] }}</span>
            </div>
            <p class="text-xs text-gray-500 mb-2"><span class="font-medium text-gray-700">{{ $area }}</span> &middot; Fee: {{ $fee }}</p>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">{{ $approach }}</p>
            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <span class="text-xs text-gray-400">{{ $time }}</span>
                @if($status === 'pending')
                <div class="flex gap-2">
                    <button class="px-3 py-1.5 bg-legal-600 hover:bg-legal-700 text-white text-xs font-medium rounded-lg transition-all">Accept</button>
                    <button class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium rounded-lg transition-all">Decline</button>
                    <button class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg transition-all">Message</button>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
