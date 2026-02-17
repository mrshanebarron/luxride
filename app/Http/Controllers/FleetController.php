<?php

namespace App\Http\Controllers;

class FleetController extends Controller
{
    private function allVehicles()
    {
        return [
            ['slug'=>'business-sedan','name'=>'Business Sedan','tagline'=>'The standard of excellence','class'=>'Business','vehicle'=>'Mercedes-Benz E-Class / BMW 5 Series','passengers'=>3,'luggage'=>2,'price_from'=>85,'per_km'=>2.40,'features'=>['Leather interior','Climate control','Complimentary water','Phone charger','Wi-Fi','Meet & greet'],'description'=>'Our Business Sedan is perfect for airport transfers and city rides. A premium sedan with professional chauffeur, ideal for executives who value comfort and punctuality.'],
            ['slug'=>'first-class','name'=>'First Class','tagline'=>'When only the best will do','class'=>'First Class','vehicle'=>'Mercedes-Benz S-Class / BMW 7 Series','passengers'=>3,'luggage'=>2,'price_from'=>135,'per_km'=>3.80,'features'=>['Massage seats','Rear entertainment','Champagne service','Noise-cancelling cabin','Premium Wi-Fi','Executive privacy partition'],'description'=>'The First Class experience offers the pinnacle of automotive luxury. Rear massage seats, a whisper-quiet cabin, and a chauffeur trained in executive protocol.'],
            ['slug'=>'business-suv','name'=>'Business SUV','tagline'=>'Space meets sophistication','class'=>'Business','vehicle'=>'Mercedes-Benz GLE / BMW X5','passengers'=>5,'luggage'=>4,'price_from'=>110,'per_km'=>2.90,'features'=>['Elevated seating','Extra luggage space','Leather interior','Climate zones','Phone charger','Wi-Fi'],'description'=>'When you need extra space without sacrificing comfort. Perfect for families, groups, or anyone traveling with more luggage.'],
            ['slug'=>'luxury-van','name'=>'Luxury Van','tagline'=>'Your mobile boardroom','class'=>'Premium','vehicle'=>'Mercedes-Benz V-Class','passengers'=>6,'luggage'=>6,'price_from'=>160,'per_km'=>4.20,'features'=>['Conference seating','Table workspace','Premium sound','USB-C ports','Mini-bar','Tinted privacy glass'],'description'=>'Transform your transfer into productive time. The V-Class offers a mobile meeting room with conference seating, workspace tables, and complete connectivity.'],
            ['slug'=>'sprinter','name'=>'Sprinter VIP','tagline'=>'Group luxury, redefined','class'=>'Premium','vehicle'=>'Mercedes-Benz Sprinter','passengers'=>12,'luggage'=>12,'price_from'=>220,'per_km'=>5.50,'features'=>['VIP lounge seating','Overhead storage','Entertainment system','USB-C ports','Climate control','Luggage compartment'],'description'=>'For larger groups traveling together. The Sprinter VIP combines the space of a minibus with the luxury appointments of a first-class cabin.'],
            ['slug'=>'electric','name'=>'Electric','tagline'=>'Silent luxury, zero emissions','class'=>'Eco','vehicle'=>'Tesla Model S / Mercedes EQS','passengers'=>3,'luggage'=>2,'price_from'=>95,'per_km'=>2.60,'features'=>['Zero emissions','Silent ride','Premium interior','Autopilot comfort','Phone charger','Wi-Fi'],'description'=>'For the environmentally conscious traveler who refuses to compromise on luxury. Our electric fleet offers the same premium experience with zero emissions.'],
        ];
    }

    public function index()
    {
        $vehicles = $this->allVehicles();
        return view('fleet.index', compact('vehicles'));
    }

    public function show($slug)
    {
        $vehicles = $this->allVehicles();
        $vehicle = collect($vehicles)->firstWhere('slug', $slug) ?? $vehicles[0];
        $others = collect($vehicles)->where('slug', '!=', $vehicle['slug'])->take(3)->values()->all();
        return view('fleet.show', compact('vehicle', 'others'));
    }
}
