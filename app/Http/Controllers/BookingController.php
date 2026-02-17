<?php

namespace App\Http\Controllers;

class BookingController extends Controller
{
    public function create()
    {
        $serviceTypes = ['Airport Transfer','Hourly Hire','City-to-City','Roadshow','Event Transfer'];
        $cities = ['Zürich','Geneva','London','Paris','Munich','Milan','Basel','Bern','Lausanne','Lucerne'];
        return view('booking.create', compact('serviceTypes', 'cities'));
    }

    public function vehicle()
    {
        $vehicles = [
            ['name'=>'Business Sedan','vehicle'=>'Mercedes E-Class','passengers'=>3,'luggage'=>2,'price'=>'CHF 85','time'=>'45 min','class'=>'Business'],
            ['name'=>'First Class','vehicle'=>'Mercedes S-Class','passengers'=>3,'luggage'=>2,'price'=>'CHF 135','time'=>'45 min','class'=>'First Class'],
            ['name'=>'Business SUV','vehicle'=>'Mercedes GLE','passengers'=>5,'luggage'=>4,'price'=>'CHF 110','time'=>'45 min','class'=>'Business'],
            ['name'=>'Luxury Van','vehicle'=>'Mercedes V-Class','passengers'=>6,'luggage'=>6,'price'=>'CHF 160','time'=>'45 min','class'=>'Premium'],
        ];
        return view('booking.vehicle', compact('vehicles'));
    }

    public function details()
    {
        $booking = ['from'=>'Zürich Airport (ZRH)','to'=>'Baur au Lac Hotel, Zürich','date'=>'Feb 20, 2026','time'=>'14:30','vehicle'=>'First Class — Mercedes S-Class','price'=>'CHF 135','flight'=>'LX 318'];
        return view('booking.details', compact('booking'));
    }

    public function confirmation()
    {
        $booking = [
            'ref'=>'LR-'.strtoupper(substr(md5(now()), 0, 8)),
            'from'=>'Zürich Airport (ZRH)',
            'to'=>'Baur au Lac Hotel, Zürich',
            'date'=>'Thu, Feb 20, 2026',
            'time'=>'14:30',
            'vehicle'=>'First Class — Mercedes S-Class',
            'chauffeur'=>'Stefan Koller',
            'chauffeur_rating'=>'4.97',
            'price'=>'CHF 135',
            'flight'=>'LX 318',
            'passenger'=>'Dr. Helena Weiss',
        ];
        return view('booking.confirmation', compact('booking'));
    }

    public function track($code)
    {
        $tracking = [
            'ref'=>strtoupper($code),
            'status'=>'en_route',
            'chauffeur'=>'Stefan Koller',
            'vehicle'=>'Mercedes-Benz S 500 — ZH 482 917',
            'eta'=>'12 min',
            'from'=>'Zürich Airport (ZRH)',
            'to'=>'Baur au Lac Hotel, Zürich',
            'pickup_time'=>'14:30',
            'chauffeur_phone'=>'+41 79 xxx xxxx',
            'updates'=>[
                ['time'=>'14:18','text'=>'Chauffeur arriving at Terminal 1, Arrivals'],
                ['time'=>'14:10','text'=>'Chauffeur en route to pickup location'],
                ['time'=>'14:00','text'=>'Ride confirmed — chauffeur Stefan K. assigned'],
                ['time'=>'13:45','text'=>'Flight LX 318 landed on time'],
            ],
        ];
        return view('booking.track', compact('tracking'));
    }
}
