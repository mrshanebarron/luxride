<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FleetController;
use App\Http\Controllers\DashboardController;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Fleet
Route::get('/fleet', [FleetController::class, 'index'])->name('fleet.index');
Route::get('/fleet/{slug}', [FleetController::class, 'show'])->name('fleet.show');

// Booking flow
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::get('/book/vehicle', [BookingController::class, 'vehicle'])->name('booking.vehicle');
Route::get('/book/details', [BookingController::class, 'details'])->name('booking.details');
Route::get('/book/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');

// Rider tracking
Route::get('/track/{code}', [BookingController::class, 'track'])->name('booking.track');

// Dashboard (chauffeur partner)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/rides', [DashboardController::class, 'rides'])->name('dashboard.rides');
Route::get('/dashboard/earnings', [DashboardController::class, 'earnings'])->name('dashboard.earnings');
Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');

// Admin
Route::get('/admin', [DashboardController::class, 'admin'])->name('admin');
Route::get('/admin/bookings', [DashboardController::class, 'adminBookings'])->name('admin.bookings');
Route::get('/admin/chauffeurs', [DashboardController::class, 'adminChauffeurs'])->name('admin.chauffeurs');
