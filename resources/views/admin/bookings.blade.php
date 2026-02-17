@extends('layouts.admin')
@section('title', 'All Bookings')
@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="font-display text-2xl font-bold text-white">All Bookings</h1>
        <p class="text-sm text-gray-400 mt-1">Manage and track all ride bookings.</p>
    </div>
    <div class="flex gap-2">
        <button class="px-3 py-1.5 bg-gold-400/10 text-gold-400 text-xs font-medium rounded-lg">All</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Pending</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Confirmed</button>
        <button class="px-3 py-1.5 text-gray-500 hover:text-white text-xs font-medium rounded-lg transition-colors">Completed</button>
    </div>
</div>

<div class="bg-lux-900 border border-white/5 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Ref</th>
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Passenger</th>
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Route</th>
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Date</th>
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Vehicle</th>
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Chauffeur</th>
                    <th class="px-5 py-3 text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Price</th>
                    <th class="px-5 py-3 text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Payment</th>
                    <th class="px-5 py-3 text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($bookings as $b)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="px-5 py-4 text-xs text-gold-400 font-mono">{{ $b['ref'] }}</td>
                    <td class="px-5 py-4 text-sm text-white">{{ $b['passenger'] }}</td>
                    <td class="px-5 py-4 text-xs text-gray-400">{{ $b['from'] }}<br>&darr; {{ $b['to'] }}</td>
                    <td class="px-5 py-4 text-xs text-gray-400 font-mono">{{ $b['date'] }}</td>
                    <td class="px-5 py-4 text-xs text-gray-400">{{ $b['vehicle'] }}</td>
                    <td class="px-5 py-4 text-sm {{ $b['chauffeur'] === '—' ? 'text-gold-400' : 'text-gray-300' }}">{{ $b['chauffeur'] === '—' ? 'Unassigned' : $b['chauffeur'] }}</td>
                    <td class="px-5 py-4 text-sm font-mono font-semibold text-white text-right">{{ $b['price'] }}</td>
                    <td class="px-5 py-4 text-xs text-gray-500">{{ $b['payment'] }}</td>
                    <td class="px-5 py-4 text-right">
                        <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider font-semibold {{ $b['status'] === 'pending' ? 'bg-gold-400/10 text-gold-400' : 'bg-white/5 text-gray-500' }}">{{ $b['status'] }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
