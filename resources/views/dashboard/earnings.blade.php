@extends('layouts.dashboard')
@section('title', 'Earnings')
@section('content')
<div class="mb-8">
    <h1 class="font-display text-2xl font-bold text-white">Earnings</h1>
    <p class="text-sm text-gray-400 mt-1">Track your income and payout schedule.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['Month Total',$monthTotal,'text-gold-400'],
        ['Rides This Month',$monthRides,'text-white'],
        ['Avg per Ride',$avgPerRide,'text-white'],
        ['Pending Payout',$pending,'text-gold-400'],
    ] as [$label,$val,$color])
    <div class="bg-lux-900 border border-white/5 rounded-xl p-5">
        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">{{ $label }}</p>
        <p class="text-2xl font-bold {{ $color }} font-mono">{{ $val }}</p>
    </div>
    @endforeach
</div>

<div class="bg-lux-900 border border-white/5 rounded-2xl p-6 mb-8">
    <h2 class="font-display text-lg font-bold text-white mb-6">This Week</h2>
    <div class="flex items-end gap-3 h-48">
        @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i => $day)
        @php $max = max($weekly); $height = $max > 0 ? ($weekly[$i] / $max * 100) : 0; @endphp
        <div class="flex-1 flex flex-col items-center gap-2">
            <span class="text-xs font-mono text-gray-400">{{ $weekly[$i] > 0 ? 'CHF '.$weekly[$i] : '—' }}</span>
            <div class="w-full rounded-t-lg transition-all {{ $weekly[$i] > 0 ? 'bg-gold-400/80' : 'bg-lux-800' }}" style="height: {{ max($height, 4) }}%"></div>
            <span class="text-[10px] text-gray-500 uppercase">{{ $day }}</span>
        </div>
        @endforeach
    </div>
</div>

<div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
    <h2 class="font-display text-lg font-bold text-white mb-4">Payout Schedule</h2>
    <div class="space-y-3">
        @foreach([
            ['Feb 14, 2026','CHF 2,340','Paid','paid'],
            ['Feb 7, 2026','CHF 1,890','Paid','paid'],
            ['Jan 31, 2026','CHF 2,610','Paid','paid'],
            ['Feb 21, 2026','CHF 1,240','Pending','pending'],
        ] as [$date,$amount,$label,$st])
        <div class="flex items-center justify-between py-2 {{ $loop->last ? '' : 'border-b border-white/5' }}">
            <span class="text-sm text-gray-400">{{ $date }}</span>
            <div class="flex items-center gap-4">
                <span class="text-sm font-mono font-semibold text-white">{{ $amount }}</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider font-semibold {{ $st === 'paid' ? 'bg-white/5 text-gray-500' : 'bg-gold-400/10 text-gold-400' }}">{{ $label }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
