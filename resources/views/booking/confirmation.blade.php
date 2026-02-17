@extends('layouts.app')
@section('title', 'Booking Confirmed')
@section('content')
<div class="max-w-3xl mx-auto px-6 py-16 text-center">
    {{-- Progress --}}
    <div class="flex items-center justify-center gap-2 mb-12">
        @foreach(['Trip Details','Vehicle','Passenger','Confirmation'] as $i => $step)
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold bg-gold-400 text-lux-950">{{ $i < 3 ? '✓' : '✓' }}</div>
            <span class="text-xs text-white hidden sm:inline">{{ $step }}</span>
            @if($i < 3)<div class="w-8 h-px bg-gold-400/30"></div>@endif
        </div>
        @endforeach
    </div>

    <div class="w-16 h-16 bg-gold-400/10 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-8 h-8 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="font-display text-3xl font-bold text-white mb-2">Booking Confirmed</h1>
    <p class="text-gray-400 mb-8">Your chauffeur is reserved. A confirmation has been sent to your email.</p>

    <div class="bg-lux-900 border border-white/5 rounded-2xl p-8 text-left mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Booking Reference</p>
                <p class="font-mono text-2xl font-bold text-gold-400 mt-1">{{ $booking['ref'] }}</p>
            </div>
            <a href="{{ route('booking.track', strtolower($booking['ref'])) }}" class="px-4 py-2 border border-gold-400/30 text-gold-400 text-xs font-semibold rounded-lg hover:bg-gold-400/10 transition-all">Track Ride</a>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Route</p>
                    <p class="text-sm text-white">{{ $booking['from'] }}</p>
                    <p class="text-xs text-gray-500 my-1">&darr;</p>
                    <p class="text-sm text-white">{{ $booking['to'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Date & Time</p>
                    <p class="text-sm text-white">{{ $booking['date'] }} at {{ $booking['time'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Flight</p>
                    <p class="text-sm text-white font-mono">{{ $booking['flight'] }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Vehicle</p>
                    <p class="text-sm text-white">{{ $booking['vehicle'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Chauffeur</p>
                    <p class="text-sm text-white">{{ $booking['chauffeur'] }} <span class="text-gold-400 text-xs ml-1">★ {{ $booking['chauffeur_rating'] }}</span></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Passenger</p>
                    <p class="text-sm text-white">{{ $booking['passenger'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Total</p>
                    <p class="text-xl font-bold text-gold-400 font-mono">{{ $booking['price'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-lux-900 border border-white/5 rounded-xl p-6 mb-8">
        <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-3">What Happens Next</h3>
        <div class="grid sm:grid-cols-3 gap-4 text-sm text-gray-400">
            <div><p class="text-white font-medium mb-1">Flight Monitoring</p><p class="text-xs">We track your flight in real-time and adjust pickup if delayed.</p></div>
            <div><p class="text-white font-medium mb-1">Meet & Greet</p><p class="text-xs">Your chauffeur waits at arrivals with a name sign.</p></div>
            <div><p class="text-white font-medium mb-1">60 Min Waiting</p><p class="text-xs">Complimentary waiting time at airports. No rush.</p></div>
        </div>
    </div>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('home') }}" class="px-6 py-2.5 border border-white/10 text-gray-400 hover:text-white text-sm rounded-lg transition-all">Back to Home</a>
        <a href="{{ route('booking.create') }}" class="px-6 py-2.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Book Another Ride</a>
    </div>
</div>
@endsection
