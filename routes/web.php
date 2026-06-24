<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\LaundryController;
use App\Http\Controllers\FnbController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\ReportController;

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/dashboard', [ReservationController::class, 'dashboard'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Guests Management
    Route::resource('guests', GuestController::class);
    Route::get('guests/{guest}/print', [GuestController::class, 'print'])->name('guests.print');

    // Reservations & Rooms Status
    Route::get('reservations/rooms', [ReservationController::class, 'rooms'])->name('reservations.rooms');
    Route::resource('reservations', ReservationController::class)->except(['destroy']);
    Route::get('reservations/{reservation}/checkin', [ReservationController::class, 'checkinForm'])->name('reservations.checkin.form');
    Route::post('reservations/{reservation}/checkin', [ReservationController::class, 'checkin'])->name('reservations.checkin');
    Route::post('reservations/{reservation}/request-inspection', [ReservationController::class, 'requestInspection'])->name('reservations.request-inspection');
    Route::post('reservations/{reservation}/checkout', [ReservationController::class, 'checkout'])->name('reservations.checkout');

    // Invoices and Payments
    Route::get('invoices/{invoice}', [ReservationController::class, 'invoiceShow'])->name('invoices.show');
    Route::post('invoices/{invoice}/pay', [ReservationController::class, 'invoicePay'])->name('invoices.pay');

    // F&B orders (FO ordering and F&B kitchen status updates)
    Route::get('fnb/order', [FnbController::class, 'orderForm'])->name('fnb.order-form');
    Route::post('fnb/order', [FnbController::class, 'placeOrder'])->name('fnb.place-order');
    Route::get('fnb/kitchen', [FnbController::class, 'kitchenDashboard'])->name('fnb.kitchen');
    Route::post('fnb/kitchen/orders/{order}/status', [FnbController::class, 'updateStatus'])->name('fnb.update-status');

    // Laundry requests
    Route::get('laundry/request', [LaundryController::class, 'requestForm'])->name('laundry.request-form');
    Route::post('laundry/request', [LaundryController::class, 'placeRequest'])->name('laundry.place-request');

    // Housekeeping actions
    Route::get('housekeeping/dashboard', [HousekeepingController::class, 'dashboard'])->name('housekeeping.dashboard');
    Route::post('housekeeping/rooms/{room}/status', [HousekeepingController::class, 'updateRoomStatus'])->name('housekeeping.update-room-status');
    Route::post('housekeeping/laundry/{laundry}/status', [HousekeepingController::class, 'updateLaundryStatus'])->name('housekeeping.update-laundry-status');
    Route::get('housekeeping/inspections', [HousekeepingController::class, 'inspections'])->name('housekeeping.inspections');
    Route::get('housekeeping/inspections/{inspection}/edit', [HousekeepingController::class, 'editInspection'])->name('housekeeping.edit-inspection');
    Route::post('housekeeping/inspections/{inspection}/submit', [HousekeepingController::class, 'submitInspection'])->name('housekeeping.submit-inspection');

    // Reports module
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';
