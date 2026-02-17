@extends('layouts.app')
@section('title', 'Register as Advocate')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-lg">
        <div class="text-center mb-8"><h1 class="font-display text-3xl font-bold text-gray-900">Join as an Advocate</h1><p class="text-sm text-gray-500 mt-2">Get matched with cases that need your expertise</p></div>
        <div class="bg-white border border-gray-200 rounded-xl p-8">
            <form class="space-y-4">
                <div class="grid grid-cols-2 gap-4"><div><label class="text-sm font-medium text-gray-700 block mb-1.5">First Name</label><input type="text" placeholder="Priya" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div><div><label class="text-sm font-medium text-gray-700 block mb-1.5">Last Name</label><input type="text" placeholder="Sharma" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Email</label><input type="email" placeholder="priya@lawfirm.in" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Bar Council Registration No.</label><input type="text" placeholder="BCI/MAH/2015/08421" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="text-sm font-medium text-gray-700 block mb-1.5">City</label><select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"><option>Select city...</option>@foreach(['Mumbai','Delhi','Bangalore','Chennai','Hyderabad','Kolkata','Pune','Ahmedabad'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
                    <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Experience</label><select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"><option>Select...</option><option>1-3 years</option><option>3-5 years</option><option>5-10 years</option><option>10-15 years</option><option>15+ years</option></select></div>
                </div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Practice Areas</label>
                    <div class="grid grid-cols-2 gap-2 mt-1">
                        @foreach(['Criminal Law','Civil Law','Family Law','Corporate Law','Tax Law','Property Law','Labour Law','Consumer Law'] as $a)
                        <label class="flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" class="rounded border-gray-300 text-legal-600"> {{ $a }}</label>
                        @endforeach
                    </div>
                </div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Court Levels</label>
                    <div class="flex flex-wrap gap-2 mt-1">
                        @foreach(['District Court','High Court','Supreme Court','Tribunals','Consumer Forum'] as $c)
                        <label class="flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" class="rounded border-gray-300 text-legal-600"> {{ $c }}</label>
                        @endforeach
                    </div>
                </div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Password</label><input type="password" placeholder="8+ characters" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <a href="{{ route('dashboard.advocate') }}" class="block w-full px-4 py-2.5 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg text-center transition-all">Create Advocate Account</a>
            </form>
            <p class="mt-4 text-center text-sm text-gray-500">Are you a litigant? <a href="{{ route('register') }}" class="text-legal-600 font-medium">Register here</a></p>
        </div>
        <div class="mt-4 p-4 bg-legal-50 border border-legal-100 rounded-lg">
            <h3 class="text-sm font-semibold text-legal-800 mb-2">Why join LegalConnect?</h3>
            <ul class="text-xs text-legal-700 space-y-1">
                <li>Get matched with cases in your area of expertise</li>
                <li>Verified profiles build trust with potential clients</li>
                <li>Secure escrow payments — get paid on time, every time</li>
                <li>Free tier available — upgrade as your practice grows</li>
            </ul>
        </div>
    </div>
</div>
@endsection
