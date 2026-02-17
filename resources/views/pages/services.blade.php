@extends('layouts.app')
@section('title', 'Services')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Our Services</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">Every Journey, Covered</h1>
        <p class="text-gray-400 mt-3 max-w-xl mx-auto">From airport pickups to multi-day roadshows, LuxRide provides premium ground transportation for every occasion.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-20">
        @foreach([
            ['Airport Transfer','Door-to-door service between any airport and your destination. Flight tracking included — your chauffeur adjusts to delays automatically. Meet & greet at arrivals with name sign.','From CHF 85','flight','Popular'],
            ['Hourly Hire','Book a chauffeur by the hour for meetings, shopping, or sightseeing. Your vehicle and driver wait between stops. Minimum 3 hours.','From CHF 75/hr','clock',null],
            ['City-to-City','Long-distance transfers between cities with premium vehicles. Ideal for Zürich–Geneva, Milan–Lugano, or any cross-border journey. Fixed prices, no surprises.','From CHF 280','route',null],
            ['Corporate Solutions','Dedicated account management, volume pricing, and centralized billing for organizations. Manage your entire fleet of bookings from one dashboard.','Custom pricing','briefcase','Enterprise'],
            ['Roadshow','Multi-stop, multi-day chauffeur service for investor roadshows, property tours, or business trips. One chauffeur, consistent service throughout.','From CHF 1,200/day','map',null],
            ['Event Transfer','Weddings, galas, conferences — we manage group transportation with precision. Multiple vehicles coordinated for seamless logistics.','Custom pricing','calendar',null],
        ] as [$title,$desc,$price,$icon,$tag])
        <div class="bg-lux-900 border border-white/5 rounded-xl p-8 hover:border-gold-400/10 transition-all relative">
            @if($tag)<span class="absolute top-4 right-4 px-2.5 py-0.5 bg-gold-400/10 text-gold-400 text-[10px] uppercase tracking-wider font-semibold rounded-full">{{ $tag }}</span>@endif
            <h3 class="font-display text-xl font-bold text-white mb-3">{{ $title }}</h3>
            <p class="text-sm text-gray-400 leading-relaxed mb-4">{{ $desc }}</p>
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-gold-400 font-mono">{{ $price }}</span>
                <a href="{{ route('booking.create') }}" class="text-xs text-gray-500 hover:text-gold-400 transition-colors">Book now &rarr;</a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Features --}}
    <div class="bg-lux-900 border border-white/5 rounded-2xl p-10">
        <h2 class="font-display text-2xl font-bold text-white text-center mb-10">Included with Every Ride</h2>
        <div class="grid md:grid-cols-4 gap-8">
            @foreach([
                ['Flight Tracking','We monitor your flight in real-time. If it\'s early or delayed, your chauffeur adjusts automatically.'],
                ['Free Waiting Time','60 minutes free waiting at airports, 15 minutes for all other pickups. No rush, no stress.'],
                ['Meet & Greet','Your chauffeur meets you at arrivals with a name sign. For VIP, we provide an escort through the terminal.'],
                ['24/7 Support','Our operations team is available around the clock. Any changes, any questions — we handle it.'],
            ] as [$title,$desc])
            <div class="text-center">
                <h4 class="text-sm font-semibold text-white mb-2">{{ $title }}</h4>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
