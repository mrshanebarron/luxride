@extends('layouts.admin')
@section('title', 'Chauffeurs')
@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="font-display text-2xl font-bold text-white">Chauffeur Network</h1>
        <p class="text-sm text-gray-400 mt-1">Manage your fleet of professional chauffeurs.</p>
    </div>
    <div class="flex gap-2">
        <button class="px-3 py-1.5 bg-gold-400/10 text-gold-400 text-xs font-medium rounded-lg">All ({{ count($chauffeurs) }})</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Available</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">On Ride</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Offline</button>
    </div>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($chauffeurs as $c)
    <div class="bg-lux-900 border border-white/5 rounded-2xl p-6 hover:border-white/10 transition-all">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-lux-800 rounded-full flex items-center justify-center">
                    <span class="text-sm font-bold text-gold-400">{{ collect(explode(' ', $c['name']))->map(fn($w) => $w[0])->join('') }}</span>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white">{{ $c['name'] }}</h3>
                    <p class="text-xs text-gray-500">{{ $c['city'] }}</p>
                </div>
            </div>
            <span class="px-2 py-1 rounded-full text-[10px] uppercase tracking-wider font-semibold
                {{ $c['status'] === 'available' ? 'bg-green-400/10 text-green-400' : ($c['status'] === 'on_ride' ? 'bg-gold-400/10 text-gold-400' : 'bg-white/5 text-gray-500') }}">
                {{ str_replace('_', ' ', $c['status']) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-3 mb-4">
            <div class="bg-lux-800/50 rounded-lg p-3">
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Rating</p>
                <p class="text-lg font-bold text-gold-400 font-mono">{{ $c['rating'] }}</p>
            </div>
            <div class="bg-lux-800/50 rounded-lg p-3">
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Rides</p>
                <p class="text-lg font-bold text-white font-mono">{{ number_format($c['rides']) }}</p>
            </div>
        </div>

        <div class="space-y-2 text-xs text-gray-400">
            <div class="flex justify-between"><span class="text-gray-500">Vehicle</span><span>Mercedes {{ $c['vehicle'] }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Plate</span><span class="font-mono">{{ $c['plate'] }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">MTD Earnings</span><span class="text-gold-400 font-mono font-semibold">{{ $c['earnings_mtd'] }}</span></div>
        </div>
    </div>
    @endforeach
</div>
@endsection
