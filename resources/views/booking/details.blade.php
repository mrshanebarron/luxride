@extends('layouts.app')
@section('title', 'Passenger Details')
@section('content')
<div class="max-w-4xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Step 3 of 4</p>
        <h1 class="font-display text-3xl font-bold text-white">Passenger Details</h1>
    </div>

    {{-- Progress --}}
    <div class="flex items-center justify-center gap-2 mb-12">
        @foreach(['Trip Details','Vehicle','Passenger','Confirmation'] as $i => $step)
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $i <= 2 ? 'bg-gold-400 text-lux-950' : 'bg-lux-800 text-gray-500' }}">{{ $i < 2 ? '✓' : $i + 1 }}</div>
            <span class="text-xs {{ $i <= 2 ? 'text-white' : 'text-gray-600' }} hidden sm:inline">{{ $step }}</span>
            @if($i < 3)<div class="w-8 h-px bg-white/10"></div>@endif
        </div>
        @endforeach
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-8">
                <h2 class="font-display text-lg font-bold text-white mb-6">Contact Information</h2>
                <div class="space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div><label class="text-xs text-gray-500 block mb-1.5">First Name</label><input type="text" value="Helena" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                        <div><label class="text-xs text-gray-500 block mb-1.5">Last Name</label><input type="text" value="Weiss" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div><label class="text-xs text-gray-500 block mb-1.5">Email</label><input type="email" value="h.weiss@company.ch" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                        <div><label class="text-xs text-gray-500 block mb-1.5">Phone</label><input type="tel" value="+41 76 234 5678" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    </div>
                </div>
            </div>

            <div class="bg-lux-900 border border-white/5 rounded-2xl p-8">
                <h2 class="font-display text-lg font-bold text-white mb-6">Payment Method</h2>
                <div class="space-y-4" x-data="{ method: 'card' }">
                    <div class="flex gap-3">
                        <button @click="method='card'" :class="method==='card' ? 'border-gold-400 bg-gold-400/10 text-white' : 'border-white/10 text-gray-500'" class="border rounded-lg px-4 py-2.5 text-xs font-medium transition-all">Credit Card</button>
                        <button @click="method='corporate'" :class="method==='corporate' ? 'border-gold-400 bg-gold-400/10 text-white' : 'border-white/10 text-gray-500'" class="border rounded-lg px-4 py-2.5 text-xs font-medium transition-all">Corporate Account</button>
                        <button @click="method='invoice'" :class="method==='invoice' ? 'border-gold-400 bg-gold-400/10 text-white' : 'border-white/10 text-gray-500'" class="border rounded-lg px-4 py-2.5 text-xs font-medium transition-all">Invoice</button>
                    </div>
                    <div x-show="method==='card'" class="space-y-4">
                        <div><label class="text-xs text-gray-500 block mb-1.5">Card Number</label><input type="text" placeholder="4242 4242 4242 4242" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="text-xs text-gray-500 block mb-1.5">Expiry</label><input type="text" placeholder="MM / YY" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                            <div><label class="text-xs text-gray-500 block mb-1.5">CVC</label><input type="text" placeholder="123" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                        </div>
                    </div>
                    <div x-show="method==='corporate'" x-cloak>
                        <div><label class="text-xs text-gray-500 block mb-1.5">Account ID</label><input type="text" placeholder="CORP-XXXX" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                    </div>
                    <div x-show="method==='invoice'" x-cloak>
                        <p class="text-xs text-gray-500">Invoice will be sent to the email address above within 24 hours of ride completion. Payment terms: 30 days.</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('booking.confirmation') }}" class="block w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-bold rounded-lg text-center transition-all">Confirm & Book — {{ $booking['price'] }}</a>
        </div>

        <div>
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-6 sticky top-28">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Trip Summary</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">From</span><span class="text-white text-right">{{ $booking['from'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">To</span><span class="text-white text-right">{{ $booking['to'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Date</span><span class="text-white">{{ $booking['date'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Time</span><span class="text-white">{{ $booking['time'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Vehicle</span><span class="text-white text-right">{{ $booking['vehicle'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Flight</span><span class="text-white font-mono">{{ $booking['flight'] }}</span></div>
                </div>
                <div class="border-t border-white/5 mt-4 pt-4 flex justify-between items-center">
                    <span class="text-gray-500 text-sm">Total</span>
                    <span class="text-2xl font-bold text-gold-400 font-mono">{{ $booking['price'] }}</span>
                </div>
                <p class="text-[10px] text-gray-600 mt-3">Free cancellation up to 24h before pickup. Meet & greet and 60 min waiting time included.</p>
            </div>
        </div>
    </div>
</div>
@endsection
