@extends('layouts.app')
@section('title', 'Premium Chauffeur Service')
@section('content')

{{-- Hero --}}
<section class="relative min-h-[85vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-lux-950 via-lux-950/95 to-lux-900"></div>
    <div class="absolute top-1/3 right-0 w-[600px] h-[600px] bg-gold-400/5 rounded-full blur-[120px]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full grid lg:grid-cols-2 gap-16 items-center">
        <div>
            <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-6">Premium Chauffeur Service</p>
            <h1 class="font-display text-5xl md:text-7xl font-bold text-white leading-[1.1] mb-6">Your Journey,<br><em class="text-gold-400">Elevated.</em></h1>
            <p class="text-gray-400 text-lg max-w-md mb-10">Professional chauffeur service across 60+ cities. Airport transfers, hourly hire, and city-to-city — always with white-glove precision.</p>
            <div class="flex gap-4">
                <a href="{{ route('booking.create') }}" class="px-8 py-3.5 bg-gold-400 hover:bg-gold-500 text-lux-950 font-semibold rounded-lg transition-all text-sm">Book a Ride</a>
                <a href="{{ route('fleet.index') }}" class="px-8 py-3.5 border border-white/10 hover:border-gold-400/30 text-white hover:text-gold-400 font-medium rounded-lg transition-all text-sm">Explore Fleet</a>
            </div>
        </div>

        {{-- Quick Booking Widget --}}
        <div class="bg-lux-900/80 backdrop-blur-xl border border-white/5 rounded-2xl p-8">
            <h3 class="text-white font-semibold mb-6">Quick Booking</h3>
            <div class="space-y-4">
                <div><label class="text-xs text-gray-500 block mb-1.5">Pickup Location</label><input type="text" value="Zürich Airport (ZRH)" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Drop-off Location</label><input type="text" placeholder="Hotel, address, or airport..." class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Date</label><input type="date" value="2026-02-20" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Time</label><input type="time" value="14:30" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                </div>
                <a href="{{ route('booking.vehicle') }}" class="block w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-bold rounded-lg text-center transition-all">Search Vehicles</a>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="py-12 border-y border-white/5 bg-lux-900/30">
    <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        @foreach([[$stats['cities'],'Cities Worldwide'],[$stats['rides_completed'],'Rides Completed'],[$stats['chauffeurs'],'Professional Chauffeurs'],[$stats['rating'],'Average Rating']] as [$val,$label])
        <div><p class="font-display text-3xl font-bold text-white">{{ $val }}</p><p class="text-xs text-gray-500 uppercase tracking-wider mt-1">{{ $label }}</p></div>
        @endforeach
    </div>
</section>

{{-- Cities --}}
<section class="py-24 px-6">
    <div class="max-w-6xl mx-auto">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Global Network</p>
        <h2 class="font-display text-3xl font-bold text-white mb-10">Available in 60+ Cities</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($cities as $city)
            <div class="bg-lux-900 border border-white/5 rounded-xl p-5 hover:border-gold-400/20 transition-all text-center">
                <p class="text-2xl font-mono font-bold text-gold-400 mb-1">{{ $city['code'] }}</p>
                <p class="text-sm text-white font-medium">{{ $city['name'] }}</p>
                <p class="text-[10px] text-gray-600 mt-1">{{ number_format($city['rides_monthly']) }} rides/mo</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-24 px-6 bg-lux-900/30 border-y border-white/5">
    <div class="max-w-6xl mx-auto">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2 text-center">Trusted by Executives</p>
        <h2 class="font-display text-3xl font-bold text-white mb-12 text-center">What Our Clients Say</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-lux-900 border border-white/5 rounded-xl p-6">
                <div class="flex gap-0.5 mb-4">@for($i=0;$i<$t['rating'];$i++)<svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                <p class="text-sm text-gray-300 leading-relaxed mb-4">"{{ $t['text'] }}"</p>
                <div><p class="text-sm font-medium text-white">{{ $t['name'] }}</p><p class="text-xs text-gray-500">{{ $t['role'] }}</p></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 px-6 text-center">
    <div class="max-w-2xl mx-auto">
        <h2 class="font-display text-4xl font-bold text-white mb-4">Ready to Ride?</h2>
        <p class="text-gray-400 mb-8">Book your chauffeur in under 60 seconds. Free cancellation up to 24 hours before your ride.</p>
        <a href="{{ route('booking.create') }}" class="inline-block px-10 py-4 bg-gold-400 hover:bg-gold-500 text-lux-950 font-bold rounded-lg transition-all">Book Your Chauffeur</a>
    </div>
</section>
@endsection
