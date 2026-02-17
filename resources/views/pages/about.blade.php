@extends('layouts.app')
@section('title', 'About')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">About LuxRide</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">The Art of Getting There</h1>
    </div>

    <div class="max-w-3xl mx-auto mb-16">
        <p class="text-gray-300 leading-relaxed mb-4">Founded in 2018 in Zürich, LuxRide was built on a simple observation: the ground transportation industry was broken. Taxis were unreliable. Ride-sharing was impersonal. And traditional limousine services were outdated.</p>
        <p class="text-gray-400 leading-relaxed mb-4">We created a platform that combines the personal touch of a private chauffeur with the technology expectations of modern business travelers. Every chauffeur is hand-selected, every vehicle is maintained to exacting standards, and every journey is tracked in real-time.</p>
        <p class="text-gray-400 leading-relaxed">Today, LuxRide operates in 60+ cities across Europe, with plans to expand to the Middle East and Asia in 2026. We serve executives, corporations, and discerning travelers who refuse to compromise on quality.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mb-16">
        @foreach([
            ['Precision','Every ride is planned to the minute. Flight tracking, traffic routing, and contingency planning ensure you arrive exactly when you need to.'],
            ['Discretion','Our chauffeurs are trained in executive protocol. Conversations stay private, schedules stay confidential, and your comfort comes first.'],
            ['Excellence','From the vehicle condition to the chauffeur\'s attire, every detail is curated. We don\'t just meet expectations — we set them.'],
        ] as [$title,$desc])
        <div class="bg-lux-900 border border-white/5 rounded-xl p-6 text-center">
            <h3 class="font-display text-lg font-bold text-white mb-3">{{ $title }}</h3>
            <p class="text-sm text-gray-400 leading-relaxed">{{ $desc }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-lux-900 border border-white/5 rounded-2xl p-10 text-center">
        <h2 class="font-display text-2xl font-bold text-white mb-4">Join the LuxRide Network</h2>
        <p class="text-gray-400 max-w-xl mx-auto mb-6">We're always looking for exceptional chauffeurs to join our network. Competitive earnings, flexible hours, and a platform built to help you succeed.</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-gold-400 hover:bg-gold-500 text-lux-950 text-sm font-semibold rounded-lg transition-all">Apply as Chauffeur</a>
    </div>
</div>
@endsection
