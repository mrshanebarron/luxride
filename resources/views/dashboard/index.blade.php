@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('content')
<div class="mb-8">
    <h1 class="font-display text-2xl font-bold text-white">Good afternoon, Stefan</h1>
    <p class="text-sm text-gray-400 mt-1">Here's your day at a glance.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @foreach([
        ['Rides Today',$stats['rides_today'],'text-white'],
        ['This Week',$stats['rides_week'],'text-white'],
        ['Weekly Earnings',$stats['earnings_week'],'text-gold-400'],
        ['Rating',$stats['rating'],'text-gold-400'],
        ['Acceptance',$stats['acceptance'],'text-white'],
        ['Completion',$stats['completion'],'text-white'],
    ] as [$label,$val,$color])
    <div class="bg-lux-900 border border-white/5 rounded-xl p-5">
        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">{{ $label }}</p>
        <p class="text-2xl font-bold {{ $color }} font-mono">{{ $val }}</p>
    </div>
    @endforeach
</div>

<div class="bg-lux-900 border border-white/5 rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
        <h2 class="font-display text-lg font-bold text-white">Today's Rides</h2>
        <a href="{{ route('dashboard.rides') }}" class="text-xs text-gray-500 hover:text-gold-400 transition-colors">View all &rarr;</a>
    </div>
    <div class="divide-y divide-white/5">
        @foreach($todayRides as $ride)
        <div class="px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="text-center w-14">
                    <p class="text-sm font-bold text-white font-mono">{{ $ride['time'] }}</p>
                </div>
                <div>
                    <p class="text-sm text-white">{{ $ride['from'] }} &rarr; {{ $ride['to'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $ride['passenger'] }} &middot; {{ $ride['vehicle'] }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm font-mono font-semibold {{ $ride['status'] === 'completed' ? 'text-gray-500' : 'text-gold-400' }}">{{ $ride['price'] }}</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider font-semibold {{ $ride['status'] === 'completed' ? 'bg-white/5 text-gray-500' : 'bg-gold-400/10 text-gold-400' }}">{{ $ride['status'] }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
