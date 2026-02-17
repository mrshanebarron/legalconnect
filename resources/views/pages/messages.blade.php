@extends('layouts.app')
@section('title', 'Messages')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-display font-bold text-gray-900">Messages</h1>
        <a href="{{ route('dashboard') }}" class="text-sm text-legal-600 hover:text-legal-700">&larr; Back to Dashboard</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden grid md:grid-cols-3" style="min-height: 500px">
        {{-- Conversation list --}}
        <div class="border-r border-gray-200">
            <div class="p-3 border-b border-gray-100"><input type="text" placeholder="Search messages..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-legal-400"></div>
            @foreach([
                ['Adv. Rajesh Iyer','Property case update — documents received','10 min ago',true,true],
                ['Adv. Sneha Gupta','Thank you for considering my proposal...','2 hours ago',true,false],
                ['Adv. Vikram Joshi','The consumer forum hearing is scheduled...','Yesterday',false,false],
                ['Adv. Priya Nair','I understand your decision. Best of luck...','2 days ago',false,false],
            ] as [$name,$preview,$time,$unread,$active])
            <div class="flex items-start gap-3 p-3 cursor-pointer transition-colors {{ $active ? 'bg-legal-50 border-l-2 border-legal-600' : 'hover:bg-gray-50' }}">
                <div class="w-9 h-9 bg-legal-100 rounded-full flex items-center justify-center text-legal-600 text-xs font-bold shrink-0">{{ collect(explode(' ', str_replace('Adv. ','',$name)))->map(fn($w) => $w[0])->take(2)->join('') }}</div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between"><p class="text-sm font-medium text-gray-900 truncate">{{ $name }}</p><span class="text-[10px] text-gray-400 shrink-0">{{ $time }}</span></div>
                    <p class="text-xs text-gray-500 truncate {{ $unread ? 'font-medium text-gray-700' : '' }}">{{ $preview }}</p>
                </div>
                @if($unread)<div class="w-2 h-2 bg-legal-600 rounded-full mt-2 shrink-0"></div>@endif
            </div>
            @endforeach
        </div>

        {{-- Active conversation --}}
        <div class="md:col-span-2 flex flex-col">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-legal-100 rounded-full flex items-center justify-center text-legal-600 text-xs font-bold">RI</div>
                <div><p class="text-sm font-medium text-gray-900">Adv. Rajesh Iyer</p><p class="text-[10px] text-emerald-600">Online</p></div>
            </div>
            <div class="flex-1 p-4 space-y-4 overflow-y-auto">
                <div class="flex justify-start"><div class="bg-gray-100 rounded-xl rounded-tl-sm px-4 py-2.5 max-w-xs"><p class="text-sm text-gray-700">Good morning Rahul. I've reviewed the property documents you sent. The title deed shows a clear succession path.</p><p class="text-[10px] text-gray-400 mt-1">10:15 AM</p></div></div>
                <div class="flex justify-end"><div class="bg-legal-600 rounded-xl rounded-tr-sm px-4 py-2.5 max-w-xs"><p class="text-sm text-white">That's great news. What are the next steps?</p><p class="text-[10px] text-legal-200 mt-1">10:22 AM</p></div></div>
                <div class="flex justify-start"><div class="bg-gray-100 rounded-xl rounded-tl-sm px-4 py-2.5 max-w-xs"><p class="text-sm text-gray-700">We need to file the partition suit at the Patna District Court. I'll draft the petition this week. Can you provide your father's death certificate and the family tree document?</p><p class="text-[10px] text-gray-400 mt-1">10:24 AM</p></div></div>
                <div class="flex justify-end"><div class="bg-legal-600 rounded-xl rounded-tr-sm px-4 py-2.5 max-w-xs"><p class="text-sm text-white">Yes, I have both. I'll upload them to the case file today.</p><p class="text-[10px] text-legal-200 mt-1">10:30 AM</p></div></div>
                <div class="flex justify-start"><div class="bg-gray-100 rounded-xl rounded-tl-sm px-4 py-2.5 max-w-xs"><p class="text-sm text-gray-700">Perfect. I'll also need the original sale deed from 1987 and any correspondence with the other family members regarding the property. Once I have everything, I can file within 5-7 business days.</p><p class="text-[10px] text-gray-400 mt-1">10:32 AM</p></div></div>
            </div>
            <div class="p-3 border-t border-gray-100">
                <div class="flex gap-2">
                    <input type="text" placeholder="Type a message..." class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-400">
                    <button class="px-4 py-2.5 bg-legal-600 hover:bg-legal-700 text-white text-sm font-medium rounded-lg transition-all">Send</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
