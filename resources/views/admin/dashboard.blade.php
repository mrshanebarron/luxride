@extends('layouts.admin')
@section('title', 'Operations Dashboard')
@section('content')
<div class="mb-8">
    <h1 class="font-display text-2xl font-bold text-white">Operations Dashboard</h1>
    <p class="text-sm text-gray-400 mt-1">Real-time overview of fleet activity.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @foreach([
        ['Active Rides',$stats['active_rides'],'text-gold-400','bg-gold-400/10'],
        ['Bookings Today',$stats['bookings_today'],'text-white','bg-white/5'],
        ['Revenue Today',$stats['revenue_today'],'text-gold-400','bg-gold-400/10'],
        ['Fleet Online',$stats['fleet_online'],'text-white','bg-white/5'],
        ['Pending',$stats['pending_bookings'],'text-white','bg-white/5'],
        ['Avg Rating',$stats['avg_rating'],'text-gold-400','bg-gold-400/10'],
    ] as [$label,$val,$color,$bg])
    <div class="bg-lux-900 border border-white/5 rounded-xl p-5">
        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">{{ $label }}</p>
        <p class="text-2xl font-bold {{ $color }} font-mono">{{ $val }}</p>
    </div>
    @endforeach
</div>

<div class="bg-lux-900 border border-white/5 rounded-2xl overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
        <h2 class="font-display text-lg font-bold text-white">Upcoming Bookings</h2>
        <a href="{{ route('admin.bookings') }}" class="text-xs text-gray-500 hover:text-gold-400 transition-colors">View all &rarr;</a>
    </div>
    <div class="divide-y divide-white/5">
        @foreach($recentBookings as $b)
        <div class="px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="text-xs text-gold-400 font-mono w-24">{{ $b['ref'] }}</span>
                <div>
                    <p class="text-sm text-white">{{ $b['passenger'] }}</p>
                    <p class="text-xs text-gray-500">{{ $b['from'] }} &rarr; {{ $b['to'] }} &middot; {{ $b['vehicle'] }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-400 font-mono">{{ $b['time'] }}</span>
                <span class="text-xs text-gray-500">{{ $b['chauffeur'] }}</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider font-semibold {{ $b['status'] === 'pending' ? 'bg-gold-400/10 text-gold-400' : ($b['status'] === 'assigned' ? 'bg-blue-400/10 text-blue-400' : 'bg-white/5 text-gray-500') }}">{{ $b['status'] }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
        <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Fleet Status</h3>
        <div class="space-y-3">
            @foreach([['On Ride',12,'text-gold-400','bg-gold-400'],['Available',18,'text-green-400','bg-green-400'],['En Route to Pickup',8,'text-blue-400','bg-blue-400'],['Offline',4,'text-gray-500','bg-gray-500']] as [$label,$count,$textColor,$barColor])
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm {{ $textColor }}">{{ $label }}</span>
                    <span class="text-sm font-mono text-white">{{ $count }}</span>
                </div>
                <div class="h-1.5 bg-lux-800 rounded-full overflow-hidden"><div class="{{ $barColor }}/40 h-full rounded-full" style="width: {{ $count / 42 * 100 }}%"></div></div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
        <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Top Performing Cities</h3>
        <div class="space-y-3">
            @foreach([['Zürich',145,'CHF 24,800'],['Geneva',98,'CHF 18,200'],['London',76,'CHF 14,500'],['Munich',52,'CHF 8,900']] as [$city,$rides,$rev])
            <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b border-white/5' : '' }}">
                <div>
                    <p class="text-sm text-white font-medium">{{ $city }}</p>
                    <p class="text-xs text-gray-500">{{ $rides }} rides this month</p>
                </div>
                <span class="text-sm font-mono font-semibold text-gold-400">{{ $rev }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
