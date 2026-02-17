@extends('layouts.app')
@section('title', 'Select Vehicle')
@section('content')
<div class="max-w-4xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Step 2 of 4</p>
        <h1 class="font-display text-3xl font-bold text-white">Select Your Vehicle</h1>
        <p class="text-gray-400 mt-2">Zürich Airport (ZRH) &rarr; Baur au Lac Hotel &middot; Feb 20, 14:30</p>
    </div>

    {{-- Progress --}}
    <div class="flex items-center justify-center gap-2 mb-12">
        @foreach(['Trip Details','Vehicle','Passenger','Confirmation'] as $i => $step)
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $i <= 1 ? 'bg-gold-400 text-lux-950' : 'bg-lux-800 text-gray-500' }}">{{ $i < 1 ? '✓' : $i + 1 }}</div>
            <span class="text-xs {{ $i <= 1 ? 'text-white' : 'text-gray-600' }} hidden sm:inline">{{ $step }}</span>
            @if($i < 3)<div class="w-8 h-px bg-white/10"></div>@endif
        </div>
        @endforeach
    </div>

    <div class="space-y-4" x-data="{ selected: 'First Class' }">
        @foreach($vehicles as $v)
        <div @click="selected='{{ $v['name'] }}'" :class="selected==='{{ $v['name'] }}' ? 'border-gold-400/40 bg-lux-900' : 'border-white/5 bg-lux-900/50 hover:border-white/10'" class="border rounded-2xl p-6 cursor-pointer transition-all">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 bg-lux-800 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-[10px] text-gold-400 font-semibold uppercase tracking-wider">{{ $v['class'] }}</span>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white">{{ $v['name'] }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $v['vehicle'] }}</p>
                        <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                            <span>{{ $v['passengers'] }} passengers</span>
                            <span>{{ $v['luggage'] }} bags</span>
                            <span>{{ $v['time'] }} est.</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-white font-mono">{{ $v['price'] }}</p>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">all inclusive</p>
                </div>
            </div>
            <div x-show="selected==='{{ $v['name'] }}'" x-cloak class="mt-4 pt-4 border-t border-white/5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <svg class="w-3.5 h-3.5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Meet & greet included
                        <span class="mx-2">|</span>
                        <svg class="w-3.5 h-3.5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 60 min free waiting
                        <span class="mx-2">|</span>
                        <svg class="w-3.5 h-3.5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Flight tracking
                    </div>
                    <a href="{{ route('booking.details') }}" class="px-6 py-2.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Select & Continue</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6 text-center"><a href="{{ route('booking.create') }}" class="text-xs text-gray-500 hover:text-gold-400 transition-colors">&larr; Change trip details</a></div>
</div>
@endsection
