@extends('layouts.app')
@section('title', 'Post a Case')
@section('content')
<div class="max-w-2xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-display font-bold text-gray-900 mb-2">Post a Case</h1>
    <p class="text-sm text-gray-500 mb-8">Describe your legal matter and receive proposals from matched advocates.</p>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form class="space-y-5">
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1.5">Case Title</label>
                <input type="text" placeholder="e.g., Property Dispute in Mumbai" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1.5">Practice Area</label>
                <select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500">
                    <option>Select area...</option>
                    @foreach(['Criminal Law','Civil Law','Family Law','Corporate Law','Tax Law','Property Law','Labour Law','Consumer Law','Intellectual Property','Banking Law','Cyber Law'] as $a)<option>{{ $a }}</option>@endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1.5">City</label>
                    <select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500">
                        <option>Select city...</option>
                        @foreach(['Mumbai','Delhi','Bangalore','Chennai','Hyderabad','Kolkata','Pune','Ahmedabad','Jaipur','Lucknow'] as $c)<option>{{ $c }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1.5">Court Level</label>
                    <select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500">
                        <option>Select court...</option>
                        <option>Supreme Court</option><option>High Court</option><option>District Court</option><option>Tribunal</option><option>Consumer Forum</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1.5">Case Description</label>
                <textarea rows="5" placeholder="Describe your legal matter in detail..." class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1.5">Budget Range</label>
                    <select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500">
                        <option>Select range...</option>
                        <option>Under ₹10,000</option><option>₹10,000 - ₹25,000</option><option>₹25,000 - ₹50,000</option><option>₹50,000 - ₹1,00,000</option><option>Above ₹1,00,000</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1.5">Urgency</label>
                    <select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500">
                        <option>Low — no rush</option><option>Medium — within a week</option><option>High — urgent / immediate</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1.5">Upload Documents (optional)</label>
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p class="text-sm text-gray-500">Drag & drop files or <span class="text-legal-600 font-medium">browse</span></p>
                    <p class="text-xs text-gray-400 mt-1">PDF, DOC, JPG up to 10MB each</p>
                </div>
            </div>
            <button type="button" class="w-full px-4 py-3 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg transition-all">Post Case — Free</button>
            <p class="text-xs text-gray-500 text-center">By posting, you agree to our Terms of Service. Your details are only shared with matched advocates.</p>
        </form>
    </div>
</div>
@endsection
