@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Get in Touch</p>
        <h1 class="font-display text-4xl font-bold text-white">Contact Us</h1>
    </div>
    <div class="grid md:grid-cols-2 gap-12">
        <div class="bg-lux-900 border border-white/5 rounded-2xl p-8">
            <h2 class="font-display text-xl font-bold text-white mb-6">Send a Message</h2>
            <form class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Name</label><input type="text" placeholder="Your name" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Email</label><input type="email" placeholder="you@company.com" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                </div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Subject</label><select class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400/50"><option>General Inquiry</option><option>Corporate Account</option><option>Become a Chauffeur</option><option>Partnership</option><option>Press & Media</option></select></div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Message</label><textarea rows="5" placeholder="How can we help?" class="w-full bg-lux-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50 resize-none"></textarea></div>
                <button class="w-full py-3 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Send Message</button>
            </form>
        </div>
        <div class="space-y-6">
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-8">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Headquarters</h3>
                <div class="text-sm text-gray-400 space-y-2"><p>LuxRide AG</p><p>Talstrasse 82<br>8001 Zürich, Switzerland</p><p class="pt-2">+41 44 800 00 00<br>info@luxride.ch</p></div>
            </div>
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-8">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Support Hours</h3>
                <div class="text-sm text-gray-400 space-y-2"><p>Booking Support: <span class="text-white">24/7</span></p><p>Corporate Accounts: <span class="text-white">Mon–Fri, 8 AM – 6 PM CET</span></p><p>Chauffeur Onboarding: <span class="text-white">Mon–Fri, 9 AM – 5 PM CET</span></p></div>
            </div>
            <div class="bg-lux-900 border border-white/5 rounded-2xl p-8">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Regional Offices</h3>
                <div class="grid grid-cols-2 gap-4 text-sm text-gray-400">
                    <div><p class="text-white text-xs font-medium mb-1">London</p><p class="text-xs">48 Mayfair St, W1K</p></div>
                    <div><p class="text-white text-xs font-medium mb-1">Paris</p><p class="text-xs">12 Rue de Rivoli, 75001</p></div>
                    <div><p class="text-white text-xs font-medium mb-1">Geneva</p><p class="text-xs">Quai du Mont-Blanc 19</p></div>
                    <div><p class="text-white text-xs font-medium mb-1">Munich</p><p class="text-xs">Maximilianstr. 36</p></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
