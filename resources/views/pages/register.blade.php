@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8"><h1 class="font-display text-3xl font-bold text-gray-900">Create your account</h1><p class="text-sm text-gray-500 mt-2">Find the right advocate for your case</p></div>
        <div class="bg-white border border-gray-200 rounded-xl p-8">
            <form class="space-y-4">
                <div class="grid grid-cols-2 gap-4"><div><label class="text-sm font-medium text-gray-700 block mb-1.5">First Name</label><input type="text" placeholder="Rahul" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div><div><label class="text-sm font-medium text-gray-700 block mb-1.5">Last Name</label><input type="text" placeholder="Mehta" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Email</label><input type="email" placeholder="rahul@email.com" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Phone</label><input type="tel" placeholder="+91 98765 43210" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">City</label><select class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"><option>Select city...</option>@foreach(['Mumbai','Delhi','Bangalore','Chennai','Hyderabad','Kolkata','Pune','Ahmedabad'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Password</label><input type="password" placeholder="8+ characters" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <a href="{{ route('dashboard') }}" class="block w-full px-4 py-2.5 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg text-center transition-all">Create Account</a>
            </form>
            <p class="mt-4 text-center text-sm text-gray-500">Are you an advocate? <a href="{{ route('register.advocate') }}" class="text-legal-600 font-medium">Register here</a></p>
        </div>
    </div>
</div>
@endsection
