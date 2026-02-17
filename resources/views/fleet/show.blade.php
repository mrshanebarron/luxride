@extends('layouts.app')
@section('title', $vehicle['name'])
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="mb-4"><a href="{{ route('fleet.index') }}" class="text-xs text-gray-500 hover:text-gold-400 transition-colors">&larr; Back to Fleet</a></div>

    <div class="grid md:grid-cols-2 gap-12 mb-16">
        <div class="bg-gradient-to-br from-lux-800 to-lux-900 border border-white/5 rounded-2xl h-80 flex items-center justify-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-gold-400/10 rounded-full blur-[80px]"></div>
            <div class="text-center relative z-10">
                <span class="text-[10px] uppercase tracking-widest text-gold-400/60 font-semibold">{{ $vehicle['class'] }}</span>
                <p class="font-display text-4xl font-bold text-white mt-2">{{ $vehicle['name'] }}</p>
                <p class="text-gray-500 text-sm mt-1">{{ $vehicle['vehicle'] }}</p>
            </div>
        </div>
        <div>
            <span class="text-[10px] uppercase tracking-widest text-gold-400 font-semibold">{{ $vehicle['class'] }} Class</span>
            <h1 class="font-display text-3xl font-bold text-white mt-2 mb-2">{{ $vehicle['name'] }}</h1>
            <p class="text-gray-400 italic mb-6">{{ $vehicle['tagline'] }}</p>
            <p class="text-sm text-gray-400 leading-relaxed mb-8">{{ $vehicle['description'] }}</p>

            <div class="grid grid-cols-3 gap-4 mb-8">
                <div class="bg-lux-900 border border-white/5 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-white font-mono">{{ $vehicle['passengers'] }}</p>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Passengers</p>
                </div>
                <div class="bg-lux-900 border border-white/5 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-white font-mono">{{ $vehicle['luggage'] }}</p>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Luggage</p>
                </div>
                <div class="bg-lux-900 border border-white/5 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-gold-400 font-mono">{{ $vehicle['per_km'] }}</p>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">CHF/km</p>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('booking.create') }}" class="px-8 py-3.5 bg-gold-400 hover:bg-gold-500 text-lux-950 font-semibold rounded-lg transition-all text-sm">Book This Vehicle</a>
                <p class="text-sm text-gray-500">From <span class="text-xl font-bold text-white font-mono">CHF {{ $vehicle['price_from'] }}</span></p>
            </div>
        </div>
    </div>

    <div class="bg-lux-900 border border-white/5 rounded-2xl p-8 mb-16">
        <h2 class="font-display text-xl font-bold text-white mb-6">Included Features</h2>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($vehicle['features'] as $feature)
            <div class="flex items-center gap-3 py-2">
                <div class="w-6 h-6 rounded-full bg-gold-400/10 flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                <span class="text-sm text-gray-300">{{ $feature }}</span>
            </div>
            @endforeach
        </div>
    </div>

    @if(count($others))
    <div>
        <h2 class="font-display text-xl font-bold text-white mb-6">Other Vehicles</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($others as $o)
            <a href="{{ route('fleet.show', $o['slug']) }}" class="group bg-lux-900 border border-white/5 rounded-xl p-6 hover:border-gold-400/20 transition-all">
                <span class="text-[10px] text-gold-400 uppercase tracking-wider font-semibold">{{ $o['class'] }}</span>
                <h3 class="font-display text-lg font-bold text-white mt-1 mb-1">{{ $o['name'] }}</h3>
                <p class="text-xs text-gray-500 mb-3">{{ $o['vehicle'] }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-gold-400 font-mono">CHF {{ $o['price_from'] }}</span>
                    <span class="text-xs text-gray-600 group-hover:text-gold-400 transition-colors">View &rarr;</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
