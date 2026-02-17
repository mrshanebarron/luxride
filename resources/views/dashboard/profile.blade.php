@extends('layouts.dashboard')
@section('title', 'Profile')
@section('content')
<div class="mb-8">
    <h1 class="font-display text-2xl font-bold text-white">Profile</h1>
    <p class="text-sm text-gray-400 mt-1">Manage your chauffeur profile and vehicle information.</p>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
            <h2 class="font-display text-lg font-bold text-white mb-6">Personal Information</h2>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Full Name</label><input type="text" value="{{ $chauffeur['name'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Email</label><input type="email" value="{{ $chauffeur['email'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Phone</label><input type="tel" value="{{ $chauffeur['phone'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">City</label><input type="text" value="{{ $chauffeur['city'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">License Number</label><input type="text" value="{{ $chauffeur['license'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50" readonly></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Languages</label><input type="text" value="{{ implode(', ', $chauffeur['languages']) }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                </div>
                <button class="px-6 py-2.5 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Save Changes</button>
            </div>
        </div>

        <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
            <h2 class="font-display text-lg font-bold text-white mb-6">Vehicle Information</h2>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-3 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Vehicle</label><input type="text" value="{{ $chauffeur['vehicle'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50" readonly></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Plate</label><input type="text" value="{{ $chauffeur['plate'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50" readonly></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Color</label><input type="text" value="{{ $chauffeur['color'] }}" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400/50" readonly></div>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-lux-900 border border-white/5 rounded-2xl p-6 text-center">
            <div class="w-20 h-20 bg-lux-800 rounded-full flex items-center justify-center mx-auto mb-4"><span class="text-2xl font-bold text-gold-400">SK</span></div>
            <h3 class="text-lg font-bold text-white">{{ $chauffeur['name'] }}</h3>
            <p class="text-xs text-gray-500 mt-0.5">{{ $chauffeur['city'] }} &middot; Since {{ $chauffeur['member_since'] }}</p>
            <div class="mt-4 flex items-center justify-center gap-1">
                <span class="text-2xl font-bold text-gold-400 font-mono">{{ $chauffeur['rating'] }}</span>
                <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <p class="text-xs text-gray-500 mt-1">{{ number_format($chauffeur['rides_total']) }} rides completed</p>
        </div>

        <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
            <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Availability</h3>
            <div class="space-y-3" x-data="{ available: true }">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-400">Online Status</span>
                    <button @click="available=!available" :class="available ? 'bg-gold-400' : 'bg-lux-700'" class="w-10 h-5 rounded-full relative transition-colors">
                        <span :class="available ? 'translate-x-5' : 'translate-x-0.5'" class="block w-4 h-4 bg-white rounded-full transition-transform"></span>
                    </button>
                </div>
                <p class="text-xs text-gray-500" x-text="available ? 'You are visible to dispatchers and can receive ride requests.' : 'You are offline. No new rides will be assigned.'"></p>
            </div>
        </div>

        <div class="bg-lux-900 border border-white/5 rounded-2xl p-6">
            <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Documents</h3>
            <div class="space-y-2">
                @foreach(['Driving License','Vehicle Insurance','Background Check','First Aid Certificate'] as $doc)
                <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-gray-400">{{ $doc }}</span>
                    <span class="text-[10px] text-green-400 uppercase tracking-wider font-semibold">Verified</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
