@extends('layouts.app')
@section('title', 'Track Your Ride')
@section('content')
<div class="max-w-3xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Live Tracking</p>
        <h1 class="font-display text-3xl font-bold text-white">Your Ride is En Route</h1>
        <p class="text-gray-400 mt-2">Booking <span class="text-white font-mono">{{ $tracking['ref'] }}</span></p>
    </div>

    <div class="grid md:grid-cols-5 gap-8">
        <div class="md:col-span-3">
            {{-- Map placeholder --}}
            <div class="bg-lux-800 border border-white/5 rounded-2xl h-72 flex items-center justify-center relative overflow-hidden mb-6">
                <div class="absolute inset-0 bg-gradient-to-br from-lux-800 to-lux-900"></div>
                <div class="absolute top-4 left-4 bg-lux-950/80 backdrop-blur rounded-lg px-3 py-1.5 z-10">
                    <span class="text-xs text-gold-400 font-semibold">LIVE</span>
                </div>
                <div class="relative z-10 text-center">
                    <div class="w-12 h-12 bg-gold-400/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <div class="w-4 h-4 bg-gold-400 rounded-full animate-pulse"></div>
                    </div>
                    <p class="text-sm text-gray-400">Map view</p>
                    <p class="text-xs text-gray-600 mt-1">Real-time GPS tracking</p>
                </div>
            </div>

            {{-- ETA Card --}}
            <div class="bg-lux-900 border border-gold-400/20 rounded-2xl p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] text-gray-500 uppercase tracking-wider">Estimated Arrival</p>
                        <p class="text-3xl font-bold text-white font-mono mt-1">{{ $tracking['eta'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-white">{{ $tracking['chauffeur'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $tracking['vehicle'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Timeline --}}
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Ride Updates</h3>
                <div class="space-y-0">
                    @foreach($tracking['updates'] as $i => $update)
                    <div class="flex gap-4 {{ $i < count($tracking['updates']) - 1 ? 'pb-4' : '' }}">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full {{ $i === 0 ? 'bg-gold-400' : 'bg-lux-700' }} flex-shrink-0 mt-0.5"></div>
                            @if($i < count($tracking['updates']) - 1)<div class="w-px flex-1 {{ $i === 0 ? 'bg-gold-400/30' : 'bg-white/5' }} mt-1"></div>@endif
                        </div>
                        <div class="pb-1">
                            <p class="text-sm {{ $i === 0 ? 'text-white' : 'text-gray-400' }}">{{ $update['text'] }}</p>
                            <p class="text-[10px] text-gray-600 mt-0.5 font-mono">{{ $update['time'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="md:col-span-2 space-y-4">
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Trip Details</h3>
                <div class="space-y-3 text-sm">
                    <div><p class="text-[10px] text-gray-500 uppercase tracking-wider mb-0.5">Pickup</p><p class="text-white">{{ $tracking['from'] }}</p></div>
                    <div><p class="text-[10px] text-gray-500 uppercase tracking-wider mb-0.5">Drop-off</p><p class="text-white">{{ $tracking['to'] }}</p></div>
                    <div><p class="text-[10px] text-gray-500 uppercase tracking-wider mb-0.5">Scheduled</p><p class="text-white font-mono">{{ $tracking['pickup_time'] }}</p></div>
                </div>
            </div>

            <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Your Chauffeur</h3>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-lux-800 rounded-full flex items-center justify-center"><span class="text-sm font-bold text-gold-400">SK</span></div>
                    <div>
                        <p class="text-sm font-medium text-white">{{ $tracking['chauffeur'] }}</p>
                        <p class="text-xs text-gray-500">★ 4.97 &middot; 1,842 rides</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mb-3">{{ $tracking['vehicle'] }}</p>
                <a href="tel:{{ $tracking['chauffeur_phone'] }}" class="block w-full py-2.5 border border-white/10 hover:border-gold-400/30 text-white text-xs font-medium rounded-lg text-center transition-all">Call Chauffeur</a>
            </div>

            <div class="bg-lux-900 border border-white/5 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500">Need help?</p>
                <p class="text-sm text-white font-medium mt-1">+41 44 800 00 00</p>
                <p class="text-[10px] text-gray-600 mt-0.5">24/7 Support</p>
            </div>
        </div>
    </div>
</div>
@endsection
