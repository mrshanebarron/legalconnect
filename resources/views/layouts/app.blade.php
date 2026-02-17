<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LegalConnect') — Advocate Matching Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Crimson+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        legal: { 50:'#f5f3ff',100:'#ede9fe',200:'#ddd6fe',300:'#c4b5fd',400:'#a78bfa',500:'#8b5cf6',600:'#7c3aed',700:'#6d28d9',800:'#5b21b6',900:'#4c1d95' },
                        gold: { 400:'#facc15',500:'#eab308',600:'#ca8a04' },
                    },
                    fontFamily: { sans:['Inter','system-ui','sans-serif'], display:['Crimson Pro','Georgia','serif'] }
                }
            }
        }
    </script>
    <style>[x-cloak]{display:none!important}</style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

{{-- Navigation --}}
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-legal-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
            </div>
            <span class="font-display text-xl font-bold text-gray-900">Legal<span class="text-legal-600">Connect</span></span>
        </a>

        <div class="hidden md:flex items-center gap-6">
            <a href="{{ route('advocates.search') }}" class="text-sm text-gray-600 hover:text-legal-600 transition-colors">Find Advocates</a>
            <a href="{{ route('cases.index') }}" class="text-sm text-gray-600 hover:text-legal-600 transition-colors">Browse Cases</a>
            <a href="{{ route('how-it-works') }}" class="text-sm text-gray-600 hover:text-legal-600 transition-colors">How It Works</a>
            <a href="{{ route('pricing') }}" class="text-sm text-gray-600 hover:text-legal-600 transition-colors">Pricing</a>
        </div>

        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Sign In</a>
            <a href="{{ route('register') }}" class="px-4 py-2 bg-legal-600 hover:bg-legal-700 text-white text-sm font-medium rounded-lg transition-all">Get Started</a>
        </div>

        <button @click="open=!open" class="md:hidden text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    </div>
    <div x-show="open" x-cloak class="md:hidden px-4 pb-4 space-y-2 border-t border-gray-100">
        <a href="{{ route('advocates.search') }}" class="block py-2 text-gray-600">Find Advocates</a>
        <a href="{{ route('cases.index') }}" class="block py-2 text-gray-600">Browse Cases</a>
        <a href="{{ route('how-it-works') }}" class="block py-2 text-gray-600">How It Works</a>
        <a href="{{ route('login') }}" class="block py-2 text-gray-600">Sign In</a>
        <a href="{{ route('register') }}" class="block py-2 px-4 bg-legal-600 text-white text-center rounded-lg">Get Started</a>
    </div>
</nav>

<main>@yield('content')</main>

{{-- Footer --}}
<footer class="bg-gray-900 text-gray-400 py-16 px-6">
    <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-12">
        <div>
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-lg bg-legal-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                </div>
                <span class="font-display text-lg font-bold text-white">LegalConnect</span>
            </div>
            <p class="text-sm leading-relaxed">India's intelligent legal marketplace. Connecting litigants with the right advocates through smart matching.</p>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-white mb-4">Platform</h4>
            <div class="space-y-2 text-sm">
                <a href="{{ route('advocates.search') }}" class="block hover:text-white transition-colors">Find Advocates</a>
                <a href="{{ route('cases.create') }}" class="block hover:text-white transition-colors">Post a Case</a>
                <a href="{{ route('how-it-works') }}" class="block hover:text-white transition-colors">How It Works</a>
                <a href="{{ route('pricing') }}" class="block hover:text-white transition-colors">Pricing</a>
            </div>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-white mb-4">For Advocates</h4>
            <div class="space-y-2 text-sm">
                <a href="{{ route('register.advocate') }}" class="block hover:text-white transition-colors">Join as Advocate</a>
                <a href="{{ route('dashboard.advocate') }}" class="block hover:text-white transition-colors">Advocate Dashboard</a>
                <a href="{{ route('cases.index') }}" class="block hover:text-white transition-colors">Browse Cases</a>
            </div>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-white mb-4">Legal</h4>
            <div class="space-y-2 text-sm">
                <a href="{{ route('about') }}" class="block hover:text-white transition-colors">About Us</a>
                <a href="#" class="block hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="block hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto mt-12 pt-8 border-t border-gray-800 text-center">
        <p class="text-sm text-gray-600">&copy; {{ date('Y') }} LegalConnect. All rights reserved.</p>
    </div>
</footer>

@stack('scripts')
</body>
</html>
