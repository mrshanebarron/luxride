@extends('layouts.app')
@section('title', 'Book a Ride')
@section('content')
<div class="max-w-3xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Step 1 of 4</p>
        <h1 class="font-display text-3xl font-bold text-white">Book Your Ride</h1>
        <p class="text-gray-400 mt-2">Enter your trip details and we'll find the perfect vehicle.</p>
    </div>

    {{-- Progress --}}
    <div class="flex items-center justify-center gap-2 mb-12">
        @foreach(['Trip Details','Vehicle','Passenger','Confirmation'] as $i => $step)
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $i === 0 ? 'bg-gold-400 text-lux-950' : 'bg-lux-800 text-gray-500' }}">{{ $i + 1 }}</div>
            <span class="text-xs {{ $i === 0 ? 'text-white' : 'text-gray-600' }} hidden sm:inline">{{ $step }}</span>
            @if($i < 3)<div class="w-8 h-px bg-white/10"></div>@endif
        </div>
        @endforeach
    </div>

    <div class="bg-lux-900 border border-white/5 rounded-2xl p-8" x-data="{ service: 'Airport Transfer' }">
        <div class="space-y-6">
            <div>
                <label class="text-xs text-gray-500 block mb-2">Service Type</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach($serviceTypes as $type)
                    <button @click="service='{{ $type }}'" :class="service==='{{ $type }}' ? 'border-gold-400 bg-gold-400/10 text-white' : 'border-white/10 text-gray-500 hover:border-white/20'" class="border rounded-lg px-3 py-2.5 text-xs font-medium transition-all">{{ $type }}</button>
                    @endforeach
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="text-xs text-gray-500 block mb-1.5">Pickup Location</label><input type="text" value="Zürich Airport (ZRH)" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Drop-off Location</label><input type="text" placeholder="Hotel, address, or airport..." class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div><label class="text-xs text-gray-500 block mb-1.5">Date</label><input type="date" value="2026-02-20" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Time</label><input type="time" value="14:30" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Passengers</label><select class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50">@for($i=1;$i<=12;$i++)<option>{{ $i }}</option>@endfor</select></div>
            </div>

            <div x-show="service==='Airport Transfer'" class="grid sm:grid-cols-2 gap-4">
                <div><label class="text-xs text-gray-500 block mb-1.5">Flight Number</label><input type="text" placeholder="e.g. LX 318" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Terminal</label><select class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"><option>Arrivals</option><option>Departures</option></select></div>
            </div>

            <div><label class="text-xs text-gray-500 block mb-1.5">Special Requests</label><textarea rows="3" placeholder="Child seats, extra stops, accessibility needs..." class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50 resize-none"></textarea></div>

            <a href="{{ route('booking.vehicle') }}" class="block w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-bold rounded-lg text-center transition-all">Search Available Vehicles</a>
        </div>
    </div>
</div>
@endsection
