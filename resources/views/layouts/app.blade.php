<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LuxRide') — Premium Chauffeur Service</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        lux: { 50:'#f7f7f8',100:'#ededf0',200:'#d8d8de',300:'#b6b5c0',400:'#8e8d9d',500:'#706f82',600:'#5a596b',700:'#4a4957',800:'#403f4a',900:'#38373f',950:'#1c1c21' },
                        gold: { 50:'#fdfaef',100:'#f9f0d0',200:'#f2df9d',300:'#eacb6a',400:'#e3b83e',500:'#d4a527',600:'#b8831d',700:'#96611b',800:'#7c4e1d',900:'#67411d',950:'#3b210c' },
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>[x-cloak]{display:none!important}</style>
    @stack('styles')
</head>
<body class="bg-lux-950 text-gray-300 font-sans antialiased">

<nav class="fixed top-0 inset-x-0 z-50 bg-lux-950/90 backdrop-blur-xl border-b border-white/5" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-gold-400 flex items-center justify-center">
                <svg class="w-5 h-5 text-lux-950" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            </div>
            <span class="font-display text-xl font-bold text-white tracking-wide">Lux<span class="text-gold-400">Ride</span></span>
        </a>

        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('services') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Services</a>
            <a href="{{ route('fleet.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Fleet</a>
            <a href="{{ route('about') }}" class="text-sm text-gray-400 hover:text-white transition-colors">About</a>
            <a href="{{ route('contact') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Contact</a>
        </div>

        <div class="hidden md:flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-white transition-colors">Chauffeur Login</a>
            <a href="{{ route('booking.create') }}" class="px-6 py-2.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Book Now</a>
        </div>

        <button @click="open=!open" class="md:hidden text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    </div>
    <div x-show="open" x-cloak class="md:hidden px-6 pb-6 space-y-3 border-t border-white/5">
        <a href="{{ route('services') }}" class="block py-2 text-gray-300">Services</a>
        <a href="{{ route('fleet.index') }}" class="block py-2 text-gray-300">Fleet</a>
        <a href="{{ route('about') }}" class="block py-2 text-gray-300">About</a>
        <a href="{{ route('contact') }}" class="block py-2 text-gray-300">Contact</a>
        <a href="{{ route('booking.create') }}" class="block py-2 px-6 bg-gold-400 text-lux-950 text-center font-semibold rounded-lg">Book Now</a>
    </div>
</nav>

<main class="pt-20">@yield('content')</main>

<footer class="bg-lux-900 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-4 gap-12">
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-lg bg-gold-400 flex items-center justify-center"><svg class="w-5 h-5 text-lux-950" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
                <span class="font-display text-lg font-bold text-white">LuxRide</span>
            </div>
            <p class="text-sm text-gray-500 leading-relaxed">Premium chauffeur service across 60+ cities worldwide. Your journey, our commitment.</p>
        </div>
        <div>
            <h4 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Services</h4>
            <div class="space-y-2 text-sm"><a href="{{ route('services') }}" class="block text-gray-500 hover:text-white transition-colors">Airport Transfers</a><a href="{{ route('services') }}" class="block text-gray-500 hover:text-white transition-colors">Hourly Hire</a><a href="{{ route('services') }}" class="block text-gray-500 hover:text-white transition-colors">City-to-City</a><a href="{{ route('services') }}" class="block text-gray-500 hover:text-white transition-colors">Corporate Solutions</a></div>
        </div>
        <div>
            <h4 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Company</h4>
            <div class="space-y-2 text-sm"><a href="{{ route('about') }}" class="block text-gray-500 hover:text-white transition-colors">About Us</a><a href="{{ route('fleet.index') }}" class="block text-gray-500 hover:text-white transition-colors">Our Fleet</a><a href="{{ route('contact') }}" class="block text-gray-500 hover:text-white transition-colors">Contact</a><a href="{{ route('dashboard') }}" class="block text-gray-500 hover:text-white transition-colors">Become a Chauffeur</a></div>
        </div>
        <div>
            <h4 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Contact</h4>
            <div class="text-sm text-gray-500 space-y-2"><p>Talstrasse 82<br>8001 Zürich, Switzerland</p><p>+41 44 800 00 00</p><p>info@luxride.ch</p></div>
        </div>
    </div>
    <div class="border-t border-white/5 py-6 text-center"><p class="text-xs text-gray-600">&copy; {{ date('Y') }} LuxRide AG. All rights reserved.</p></div>
</footer>

@stack('scripts')
</body>
</html>
