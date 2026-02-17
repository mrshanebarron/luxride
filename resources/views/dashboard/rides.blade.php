@extends('layouts.dashboard')
@section('title', 'My Rides')
@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="font-display text-2xl font-bold text-white">Ride History</h1>
        <p class="text-sm text-gray-400 mt-1">All your completed and upcoming rides.</p>
    </div>
    <div class="flex gap-2">
        <button class="px-3 py-1.5 bg-gold-400/10 text-gold-400 text-xs font-medium rounded-lg">All</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Completed</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Upcoming</button>
    </div>
</div>

<div class="bg-lux-900 border border-white/5 rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/5">
                <th class="px-6 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Reference</th>
                <th class="px-6 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Date</th>
                <th class="px-6 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Route</th>
                <th class="px-6 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Passenger</th>
                <th class="px-6 py-3 text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Fare</th>
                <th class="px-6 py-3 text-center text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Rating</th>
                <th class="px-6 py-3 text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($rides as $ride)
            <tr class="hover:bg-white/[0.02] transition-colors">
                <td class="px-6 py-4 text-xs text-gold-400 font-mono">{{ $ride['ref'] }}</td>
                <td class="px-6 py-4 text-xs text-gray-400">{{ $ride['date'] }}</td>
                <td class="px-6 py-4 text-sm text-white">{{ $ride['from'] }} &rarr; {{ $ride['to'] }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ $ride['passenger'] }}</td>
                <td class="px-6 py-4 text-sm font-mono font-semibold text-white text-right">{{ $ride['price'] }}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center gap-0.5">
                        @for($i = 0; $i < $ride['rating']; $i++)<svg class="w-3 h-3 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                    </div>
                </td>
                <td class="px-6 py-4 text-right"><span class="px-2 py-1 rounded-full text-[10px] uppercase tracking-wider font-semibold bg-white/5 text-gray-500">{{ $ride['status'] }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
