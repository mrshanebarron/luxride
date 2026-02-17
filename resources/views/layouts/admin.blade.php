<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — LuxRide Operations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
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
</head>
<body class="bg-lux-950 text-gray-300 font-sans antialiased">
<div class="flex min-h-screen">
    <aside class="w-64 bg-lux-900 border-r border-white/5 flex flex-col fixed inset-y-0 left-0 z-40">
        <div class="px-6 h-20 flex items-center border-b border-white/5">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gold-400 flex items-center justify-center"><svg class="w-4 h-4 text-lux-950" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
                <div><span class="font-display text-lg font-bold text-white">Lux<span class="text-gold-400">Ride</span></span><p class="text-[9px] text-gray-500 uppercase tracking-widest -mt-0.5">Operations</p></div>
            </a>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1">
            @foreach([
                ['admin','Dashboard','M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['admin.bookings','Bookings','M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['admin.chauffeurs','Chauffeurs','M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ] as [$route,$label,$icon])
            <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs($route) ? 'bg-gold-400/10 text-gold-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-all">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                {{ $label }}
            </a>
            @endforeach
        </nav>
        <div class="px-4 py-4 border-t border-white/5">
            <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-gray-500 hover:text-gold-400 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View Public Site
            </a>
        </div>
    </aside>
    <main class="flex-1 ml-64 p-8">@yield('content')</main>
</div>
</body>
</html>
