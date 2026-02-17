@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8"><h1 class="font-display text-3xl font-bold text-gray-900">Welcome back</h1><p class="text-sm text-gray-500 mt-2">Sign in to your LegalConnect account</p></div>
        <div class="bg-white border border-gray-200 rounded-xl p-8">
            <form class="space-y-4">
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Email</label><input type="email" value="demo@legalconnect.in" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <div><label class="text-sm font-medium text-gray-700 block mb-1.5">Password</label><input type="password" value="demopassword" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-legal-500"></div>
                <a href="{{ route('dashboard') }}" class="block w-full px-4 py-2.5 bg-legal-600 hover:bg-legal-700 text-white text-sm font-semibold rounded-lg text-center transition-all">Sign In</a>
            </form>
            <div class="mt-4 text-center space-y-2">
                <a href="{{ route('dashboard.advocate') }}" class="block text-xs text-legal-600 hover:text-legal-700">Sign in as Advocate →</a>
                <a href="{{ route('dashboard.admin') }}" class="block text-xs text-gray-500 hover:text-gray-700">Admin Panel →</a>
            </div>
            <p class="mt-4 text-center text-sm text-gray-500">Don't have an account? <a href="{{ route('register') }}" class="text-legal-600">Register</a></p>
        </div>
        <div class="mt-4 p-3 bg-legal-50 border border-legal-100 rounded-lg text-center"><p class="text-xs text-legal-700">Demo Mode — Click "Sign In" to access the dashboard</p></div>
    </div>
</div>
@endsection
