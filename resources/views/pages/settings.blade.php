@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<div class="max-w-3xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-display font-bold text-gray-900">Account Settings</h1>
        <a href="{{ route('dashboard') }}" class="text-sm text-legal-600 hover:text-legal-700">&larr; Back to Dashboard</a>
    </div>

    <div class="space-y-6">
        {{-- Profile --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Profile Information</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div><label class="text-xs font-medium text-gray-600 block mb-1.5">First Name</label><input type="text" value="Rahul" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-xs font-medium text-gray-600 block mb-1.5">Last Name</label><input type="text" value="Mehta" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-xs font-medium text-gray-600 block mb-1.5">Email</label><input type="email" value="rahul.mehta@email.com" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-xs font-medium text-gray-600 block mb-1.5">Phone</label><input type="tel" value="+91 98765 43210" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div class="md:col-span-2"><label class="text-xs font-medium text-gray-600 block mb-1.5">City</label><select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"><option selected>Mumbai</option>@foreach(['Delhi','Bangalore','Chennai','Hyderabad','Kolkata','Pune','Ahmedabad'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
            </div>
            <button class="mt-4 px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-medium rounded-lg transition-all">Save Changes</button>
        </div>

        {{-- Notifications --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6" x-data="{ email: true, sms: true, proposals: true, marketing: false }">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Notification Preferences</h3>
            <div class="space-y-3">
                @foreach([
                    ['email','Email Notifications','Receive case updates and proposals via email'],
                    ['sms','SMS Notifications','Get text alerts for urgent case updates'],
                    ['proposals','New Proposal Alerts','Be notified when advocates send proposals for your cases'],
                    ['marketing','Marketing Emails','Receive tips, platform updates, and promotional content'],
                ] as [$key,$label,$desc])
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div><p class="text-sm font-medium text-gray-900">{{ $label }}</p><p class="text-xs text-gray-500">{{ $desc }}</p></div>
                    <button @click="{{ $key }} = !{{ $key }}" :class="{{ $key }} ? 'bg-legal-600' : 'bg-gray-300'" class="relative w-10 h-5 rounded-full transition-colors">
                        <span :class="{{ $key }} ? 'translate-x-5' : 'translate-x-0.5'" class="absolute top-0.5 left-0 w-4 h-4 bg-white rounded-full shadow transition-transform"></span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Security --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Security</h3>
            <div class="space-y-4">
                <div><label class="text-xs font-medium text-gray-600 block mb-1.5">Current Password</label><input type="password" placeholder="Enter current password" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="text-xs font-medium text-gray-600 block mb-1.5">New Password</label><input type="password" placeholder="8+ characters" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                    <div><label class="text-xs font-medium text-gray-600 block mb-1.5">Confirm Password</label><input type="password" placeholder="Repeat new password" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                </div>
                <button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-all">Update Password</button>
            </div>
        </div>

        {{-- Subscription --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Subscription</h3>
            <div class="flex items-center justify-between p-4 bg-legal-50 rounded-lg border border-legal-100">
                <div><p class="text-sm font-medium text-legal-800">Free Plan</p><p class="text-xs text-legal-600">1 case/month &middot; 3 proposals/case &middot; Basic matching</p></div>
                <a href="{{ route('pricing') }}" class="px-3 py-1.5 bg-legal-600 hover:bg-legal-700 text-white text-xs font-semibold rounded-lg transition-all">Upgrade to Pro</a>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="bg-white border border-red-200 rounded-xl p-6">
            <h3 class="text-sm font-semibold text-red-600 mb-2">Danger Zone</h3>
            <p class="text-xs text-gray-500 mb-4">Once you delete your account, all your cases, messages, and reviews will be permanently removed. This action cannot be undone.</p>
            <button class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-medium rounded-lg transition-all">Delete Account</button>
        </div>
    </div>
</div>
@endsection
