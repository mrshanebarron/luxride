@extends('layouts.app')
@section('title', 'Our Fleet')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Our Fleet</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">Choose Your Vehicle</h1>
        <p class="text-gray-400 mt-3 max-w-xl mx-auto">From business sedans to VIP sprinters — every vehicle is maintained to the highest standards and driven by a professional chauffeur.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($vehicles as $v)
        <a href="{{ route('fleet.show', $v['slug']) }}" class="group bg-lux-900 border border-white/5 rounded-2xl overflow-hidden hover:border-gold-400/20 transition-all">
            <div class="h-48 bg-gradient-to-br from-lux-800 to-lux-900 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gold-400/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="text-center relative z-10">
                    <span class="text-[10px] uppercase tracking-widest text-gold-400 font-semibold">{{ $v['class'] }}</span>
                    <p class="font-display text-2xl font-bold text-white mt-1">{{ $v['name'] }}</p>
                </div>
            </div>
            <div class="p-6">
                <p class="text-xs text-gray-500 mb-3">{{ $v['vehicle'] }}</p>
                <p class="text-sm text-gray-400 leading-relaxed mb-4">{{ $v['tagline'] }}</p>
                <div class="flex items-center gap-4 text-xs text-gray-500 mb-4">
                    <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> {{ $v['passengers'] }} pax</span>
                    <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg> {{ $v['luggage'] }} bags</span>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-white/5">
                    <span class="text-lg font-bold text-gold-400 font-mono">CHF {{ $v['price_from'] }}</span>
                    <span class="text-xs text-gray-600 group-hover:text-gold-400 transition-colors">View details &rarr;</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-16 bg-lux-900 border border-white/5 rounded-2xl p-10 text-center">
        <h2 class="font-display text-2xl font-bold text-white mb-3">Need a Custom Solution?</h2>
        <p class="text-gray-400 max-w-lg mx-auto mb-6">For roadshows, corporate events, or special requests, our fleet team can arrange bespoke vehicle configurations.</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Contact Fleet Team</a>
    </div>
</div>
@endsection
