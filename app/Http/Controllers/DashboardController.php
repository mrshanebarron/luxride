<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = ['rides_today'=>4,'rides_week'=>18,'earnings_week'=>'CHF 2,340','rating'=>'4.97','acceptance'=>'98%','completion'=>'100%'];
        $todayRides = [
            ['time'=>'14:30','from'=>'ZRH Airport','to'=>'Baur au Lac','passenger'=>'Dr. H. Weiss','vehicle'=>'S-Class','status'=>'upcoming','price'=>'CHF 135'],
            ['time'=>'16:00','from'=>'Paradeplatz 1','to'=>'ZRH Airport','passenger'=>'J. Crawford','vehicle'=>'E-Class','status'=>'upcoming','price'=>'CHF 85'],
            ['time'=>'10:15','from'=>'Hotel Savoy','to'=>'Congress House','passenger'=>'S. Laurent','vehicle'=>'V-Class','status'=>'completed','price'=>'CHF 95'],
            ['time'=>'08:00','from'=>'ZRH Airport','to'=>'Dolder Grand','passenger'=>'M. Rossi','vehicle'=>'S-Class','status'=>'completed','price'=>'CHF 155'],
        ];
        return view('dashboard.index', compact('stats', 'todayRides'));
    }

    public function rides()
    {
        $rides = [
            ['ref'=>'LR-8A3F2B1C','date'=>'Feb 17','from'=>'ZRH Airport','to'=>'Baur au Lac','passenger'=>'Dr. H. Weiss','price'=>'CHF 135','rating'=>5,'status'=>'completed'],
            ['ref'=>'LR-7D2E9A4B','date'=>'Feb 17','from'=>'Paradeplatz','to'=>'ZRH Airport','passenger'=>'J. Crawford','price'=>'CHF 85','rating'=>5,'status'=>'completed'],
            ['ref'=>'LR-C5F1D8E3','date'=>'Feb 16','from'=>'Hotel Savoy','to'=>'ETH Zürich','passenger'=>'Prof. Weber','price'=>'CHF 55','rating'=>4,'status'=>'completed'],
            ['ref'=>'LR-9B3A7F6D','date'=>'Feb 16','from'=>'GVA Airport','to'=>'Four Seasons','passenger'=>'M. Brunetti','price'=>'CHF 110','rating'=>5,'status'=>'completed'],
            ['ref'=>'LR-E4C2B8A5','date'=>'Feb 15','from'=>'ZRH Airport','to'=>'Widder Hotel','passenger'=>'A. Keller','price'=>'CHF 90','rating'=>5,'status'=>'completed'],
        ];
        return view('dashboard.rides', compact('rides'));
    }

    public function earnings()
    {
        $weekly = [320, 280, 410, 520, 380, 430, 0];
        $monthTotal = 'CHF 8,940';
        $monthRides = 42;
        $avgPerRide = 'CHF 213';
        $pending = 'CHF 1,240';
        return view('dashboard.earnings', compact('weekly', 'monthTotal', 'monthRides', 'avgPerRide', 'pending'));
    }

    public function profile()
    {
        $chauffeur = ['name'=>'Stefan Koller','email'=>'s.koller@luxride.ch','phone'=>'+41 79 234 5678','city'=>'Zürich','license'=>'CH-ZH-2018-04521','languages'=>['German','English','French'],'rating'=>'4.97','rides_total'=>1842,'member_since'=>'March 2020','vehicle'=>'Mercedes-Benz S 500','plate'=>'ZH 482 917','color'=>'Obsidian Black'];
        return view('dashboard.profile', compact('chauffeur'));
    }

    public function admin()
    {
        $stats = ['active_rides'=>12,'bookings_today'=>34,'revenue_today'=>'CHF 8,450','fleet_online'=>'38/42','pending_bookings'=>5,'avg_rating'=>'4.93'];
        $recentBookings = [
            ['ref'=>'LR-8A3F2B1C','passenger'=>'Dr. H. Weiss','from'=>'ZRH','to'=>'City','vehicle'=>'S-Class','chauffeur'=>'S. Koller','time'=>'14:30','status'=>'assigned'],
            ['ref'=>'LR-F7D5E1C9','passenger'=>'UBS Group (x4)','from'=>'Hotel','to'=>'Congress','vehicle'=>'V-Class','chauffeur'=>'M. Fischer','time'=>'15:00','status'=>'assigned'],
            ['ref'=>'LR-3B9D4E7A','passenger'=>'S. Laurent','from'=>'GVA','to'=>'Hotel','vehicle'=>'E-Class','chauffeur'=>'Unassigned','time'=>'16:20','status'=>'pending'],
            ['ref'=>'LR-2C8F5A1D','passenger'=>'Corp — Nestlé','from'=>'ZRH','to'=>'Vevey','vehicle'=>'Sprinter','chauffeur'=>'R. Meier','time'=>'09:00 (tmrw)','status'=>'confirmed'],
        ];
        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }

    public function adminBookings()
    {
        $bookings = [
            ['ref'=>'LR-8A3F2B1C','passenger'=>'Dr. Helena Weiss','from'=>'ZRH Airport','to'=>'Baur au Lac, Zürich','date'=>'Feb 17, 14:30','vehicle'=>'S-Class','chauffeur'=>'Stefan Koller','price'=>'CHF 135','status'=>'confirmed','payment'=>'Corporate card'],
            ['ref'=>'LR-F7D5E1C9','passenger'=>'UBS Group (4 pax)','from'=>'Park Hyatt','to'=>'Congress House','date'=>'Feb 17, 15:00','vehicle'=>'V-Class','chauffeur'=>'Marc Fischer','price'=>'CHF 280','status'=>'confirmed','payment'=>'Invoice'],
            ['ref'=>'LR-3B9D4E7A','passenger'=>'Sophie Laurent','from'=>'GVA Airport','to'=>'Four Seasons Geneva','date'=>'Feb 17, 16:20','vehicle'=>'E-Class','chauffeur'=>'—','price'=>'CHF 95','status'=>'pending','payment'=>'Credit card'],
            ['ref'=>'LR-2C8F5A1D','passenger'=>'Nestlé Corp (8 pax)','from'=>'ZRH Airport','to'=>'Nestlé HQ, Vevey','date'=>'Feb 18, 09:00','vehicle'=>'Sprinter VIP','chauffeur'=>'René Meier','price'=>'CHF 680','status'=>'confirmed','payment'=>'Invoice'],
            ['ref'=>'LR-6E1A9C3B','passenger'=>'James Crawford','from'=>'Widder Hotel','to'=>'ZRH Airport','date'=>'Feb 18, 11:30','vehicle'=>'E-Class','chauffeur'=>'—','price'=>'CHF 85','status'=>'pending','payment'=>'Corporate card'],
        ];
        return view('admin.bookings', compact('bookings'));
    }

    public function adminChauffeurs()
    {
        $chauffeurs = [
            ['name'=>'Stefan Koller','city'=>'Zürich','vehicle'=>'S 500','plate'=>'ZH 482 917','rides'=>1842,'rating'=>'4.97','status'=>'on_ride','earnings_mtd'=>'CHF 8,940'],
            ['name'=>'Marc Fischer','city'=>'Zürich','vehicle'=>'V-Class','plate'=>'ZH 551 203','rides'=>956,'rating'=>'4.92','status'=>'available','earnings_mtd'=>'CHF 6,210'],
            ['name'=>'René Meier','city'=>'Basel','vehicle'=>'Sprinter VIP','plate'=>'BS 128 744','rides'=>1204,'rating'=>'4.95','status'=>'available','earnings_mtd'=>'CHF 7,840'],
            ['name'=>'Claudia Brunner','city'=>'Geneva','vehicle'=>'E 300','plate'=>'GE 342 891','rides'=>728,'rating'=>'4.89','status'=>'offline','earnings_mtd'=>'CHF 4,120'],
            ['name'=>'Thomas Hug','city'=>'Bern','vehicle'=>'S 500','plate'=>'BE 209 456','rides'=>1567,'rating'=>'4.96','status'=>'on_ride','earnings_mtd'=>'CHF 9,180'],
            ['name'=>'Anna Zürcher','city'=>'Zürich','vehicle'=>'EQS 450','plate'=>'ZH 789 012','rides'=>412,'rating'=>'4.91','status'=>'available','earnings_mtd'=>'CHF 3,680'],
        ];
        return view('admin.chauffeurs', compact('chauffeurs'));
    }
}
