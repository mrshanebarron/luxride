<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $cities = [
            ['name'=>'Zürich','code'=>'ZRH','rides_monthly'=>1240],
            ['name'=>'Geneva','code'=>'GVA','rides_monthly'=>890],
            ['name'=>'London','code'=>'LHR','rides_monthly'=>3200],
            ['name'=>'Paris','code'=>'CDG','rides_monthly'=>2800],
            ['name'=>'Munich','code'=>'MUC','rides_monthly'=>1100],
            ['name'=>'Milan','code'=>'MXP','rides_monthly'=>960],
        ];

        $stats = ['cities'=>'60+','rides_completed'=>'180K+','chauffeurs'=>'4,200','rating'=>'4.9'];

        $testimonials = [
            ['name'=>'Dr. Helena Weiss','role'=>'CEO, Weiss Capital','text'=>'LuxRide has become essential for our executive travel. The chauffeurs are impeccable, and the booking system makes managing corporate travel effortless.','rating'=>5],
            ['name'=>'James Crawford','role'=>'Partner, Baker McKenzie','text'=>'I use LuxRide for every airport transfer. The real-time tracking gives me peace of mind, and the vehicles are always spotless.','rating'=>5],
            ['name'=>'Sophie Laurent','role'=>'Director, Sotheby\'s Geneva','text'=>'For client entertainment, LuxRide is our go-to. The fleet selection, from S-Class to Sprinter, covers every occasion perfectly.','rating'=>5],
        ];

        return view('pages.home', compact('cities', 'stats', 'testimonials'));
    }

    public function about() { return view('pages.about'); }
    public function services() { return view('pages.services'); }
    public function contact() { return view('pages.contact'); }
}
