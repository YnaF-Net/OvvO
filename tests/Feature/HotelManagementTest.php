<?php

use App\Models\User;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Checkin;
use App\Models\RoomInspection;
use App\Models\Invoice;
use App\Models\FoodMenu;
use App\Models\FoodCategory;
use App\Models\LaundryService;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Setup roles
    $foRole = Role::create(['name' => 'Front Office']);
    $hkRole = Role::create(['name' => 'Housekeeping']);
    $fnbRole = Role::create(['name' => 'FnB']);

    // Setup users
    $this->foUser = User::factory()->create([
        'name' => 'FO Staff',
        'email' => 'fo_test@hotelayla.com',
        'password' => bcrypt('password'),
    ]);
    $this->foUser->assignRole($foRole);

    $this->hkUser = User::factory()->create([
        'name' => 'HK Staff',
        'email' => 'hk_test@hotelayla.com',
        'password' => bcrypt('password'),
    ]);
    $this->hkUser->assignRole($hkRole);

    // Setup master data
    $this->roomType = RoomType::create([
        'name' => 'Standard Room',
        'description' => 'Kamar Standard',
        'capacity' => 2,
        'breakfast_included' => false,
        'base_price' => 400000.00,
    ]);

    $this->room = Room::create([
        'room_number' => '101',
        'room_type_id' => $this->roomType->id,
        'floor' => '1',
        'status' => 'Available',
    ]);

    $this->foodCat = FoodCategory::create(['name' => 'Makanan']);
    $this->foodMenu = FoodMenu::create([
        'category_id' => $this->foodCat->id,
        'menu_name' => 'Nasi Goreng',
        'price' => 45000.00,
    ]);

    $this->laundryService = LaundryService::create([
        'service_name' => 'Cuci Lipat',
        'price' => 10000.00,
    ]);
});

test('front office can register guest and print registration form', function () {
    $response = $this->actingAs($this->foUser)
        ->post(route('guests.store'), [
            'identity_number' => '1234567890123456',
            'full_name' => 'Budiono',
            'gender' => 'L',
            'phone' => '08123456789',
            'email' => 'budiono@example.com',
            'address' => 'Jakarta',
            'profession' => 'Wirausaha',
            'company' => 'PT Mandiri',
            'nationality' => 'Indonesia',
            'birth_date' => '1990-01-01',
            'member_card_no' => 'MBR-001',
        ]);

    $response->assertRedirect(route('guests.index'));
    $this->assertDatabaseHas('guests', [
        'full_name' => 'Budiono',
        'identity_number' => '1234567890123456',
    ]);

    $guest = Guest::first();
    $printResponse = $this->actingAs($this->foUser)
        ->get(route('guests.print', $guest->id));
    $printResponse->assertStatus(250 - 50); // asserts 200
    $printResponse->assertSee('Budiono');
    $printResponse->assertSee('PT Mandiri');
});

test('front office can create reservation and process checkin with room payment', function () {
    $guest = Guest::create([
        'identity_number' => '1111111111111111',
        'full_name' => 'Siti',
        'gender' => 'P',
        'phone' => '08123456780',
    ]);

    // Create reservation
    $response = $this->actingAs($this->foUser)
        ->post(route('reservations.store'), [
            'guest_id' => $guest->id,
            'room_id' => $this->room->id,
            'checkin_date' => Carbon::today()->toDateString(),
            'checkout_date' => Carbon::tomorrow()->toDateString(),
            'extra_bed_qty' => 1,
            'extra_breakfast_qty' => 1,
        ]);

    $response->assertRedirect(route('reservations.index'));
    $this->assertDatabaseHas('reservations', [
        'guest_id' => $guest->id,
        'room_id' => $this->room->id,
        'extra_bed_qty' => 1,
        'extra_breakfast_qty' => 1,
        'status' => 'Reserved',
    ]);

    $reservation = Reservation::first();
    $this->assertEquals('Reserved', $this->room->fresh()->status);

    // Process check-in
    $checkinResponse = $this->actingAs($this->foUser)
        ->post(route('reservations.checkin', $reservation->id), [
            'deposit_type' => 'identity_card',
            'identity_card_name' => 'KTP Asli',
            'payment_method' => 'Cash',
        ]);

    $invoice = Invoice::where('reservation_id', $reservation->id)->where('invoice_type', 'room')->first();
    $checkinResponse->assertRedirect(route('invoices.show', $invoice->id));

    $this->assertEquals('CheckedIn', $reservation->fresh()->status);
    $this->assertEquals('Occupied', $this->room->fresh()->status);
    $this->assertDatabaseHas('checkins', [
        'reservation_id' => $reservation->id,
        'deposit_type' => 'identity_card',
        'identity_card_name' => 'KTP Asli',
    ]);
    
    // Check invoice calculation: Room (400k) + Extra Bed (150k) + Extra Breakfast (50k) = 600k subtotal + 60k tax = 660k total
    $this->assertEquals(660000.00, $invoice->grand_total);
    $this->assertEquals('Paid', $invoice->status);
});

test('laundry and fnb orders generate separate invoices', function () {
    $guest = Guest::create([
        'identity_number' => '1111111111111111',
        'full_name' => 'Siti',
        'gender' => 'P',
        'phone' => '08123456780',
    ]);

    $reservation = Reservation::create([
        'booking_number' => 'HKJ-101-TEST',
        'guest_id' => $guest->id,
        'room_id' => $this->room->id,
        'checkin_date' => Carbon::today(),
        'checkout_date' => Carbon::tomorrow(),
        'total_night' => 1,
        'status' => 'CheckedIn',
    ]);
    $this->room->update(['status' => 'Occupied']);

    // Order F&B
    $this->actingAs($this->foUser)
        ->post(route('fnb.place-order'), [
            'reservation_id' => $reservation->id,
            'items' => [
                ['menu_id' => $this->foodMenu->id, 'qty' => 2],
            ],
        ]);

    $fnbInvoice = Invoice::where('reservation_id', $reservation->id)->where('invoice_type', 'fnb')->first();
    $this->assertNotNull($fnbInvoice);
    $this->assertEquals('Unpaid', $fnbInvoice->status);
    // 2 x 45k = 90k subtotal + 9k tax = 99k total
    $this->assertEquals(99000.00, $fnbInvoice->grand_total);

    // Order Laundry
    $this->actingAs($this->foUser)
        ->post(route('laundry.place-request'), [
            'reservation_id' => $reservation->id,
            'items' => [
                ['service_id' => $this->laundryService->id, 'qty' => 3],
            ],
            'notes' => '3 Kaus',
        ]);

    $laundryInvoice = Invoice::where('reservation_id', $reservation->id)->where('invoice_type', 'laundry')->first();
    $this->assertNotNull($laundryInvoice);
    $this->assertEquals('Unpaid', $laundryInvoice->status);
    // 3 x 10k = 30k subtotal + 3k tax = 33k total
    $this->assertEquals(33000.00, $laundryInvoice->grand_total);
});

test('housekeeping can update room status, process inspections, and front office can complete checkout', function () {
    $guest = Guest::create([
        'identity_number' => '1111111111111111',
        'full_name' => 'Siti',
        'gender' => 'P',
        'phone' => '08123456780',
    ]);

    $reservation = Reservation::create([
        'booking_number' => 'HKJ-101-TEST',
        'guest_id' => $guest->id,
        'room_id' => $this->room->id,
        'checkin_date' => Carbon::today(),
        'checkout_date' => Carbon::tomorrow(),
        'total_night' => 1,
        'status' => 'CheckedIn',
    ]);
    $this->room->update(['status' => 'Occupied']);

    // HK updates room status to Occupied Clean
    $this->actingAs($this->hkUser)
        ->post(route('housekeeping.update-room-status', $this->room->id), [
            'status' => 'Occupied Clean',
        ]);
    $this->assertEquals('Occupied Clean', $this->room->fresh()->status);

    // FO requests checkout inspection
    $this->actingAs($this->foUser)
        ->post(route('reservations.request-inspection', $reservation->id));

    $this->assertEquals('InspectionPending', $reservation->fresh()->status);
    $inspection = RoomInspection::where('reservation_id', $reservation->id)->first();
    $this->assertNotNull($inspection);
    $this->assertEquals('Pending', $inspection->status);

    // HK conducts inspection and finds damages
    $this->actingAs($this->hkUser)
        ->post(route('housekeeping.submit-inspection', $inspection->id), [
            'room_condition' => 'Kotor / Rusak',
            'missing_items' => '1 Handuk',
            'damages' => 'Gelas pecah',
            'extra_charge' => 100000.00,
            'notes' => 'Denda gelas pecah & handuk hilang',
        ]);

    $this->assertEquals('InspectionApproved', $reservation->fresh()->status);
    $this->assertEquals('Approved', $inspection->fresh()->status);

    // Checkout process
    $this->actingAs($this->foUser)
        ->post(route('reservations.checkout', $reservation->id));

    // Should redirect/create damage invoice since there is extra charge
    $damageInvoice = Invoice::where('reservation_id', $reservation->id)->where('invoice_type', 'damage')->first();
    $this->assertNotNull($damageInvoice);
    $this->assertEquals('Unpaid', $damageInvoice->status);

    // Pay the damage invoice
    $this->actingAs($this->foUser)
        ->post(route('invoices.pay', $damageInvoice->id), [
            'payment_method' => 'Cash',
        ]);
    $this->assertEquals('Paid', $damageInvoice->fresh()->status);

    // Now finalize check out
    $this->actingAs($this->foUser)
        ->post(route('reservations.checkout', $reservation->id));

    $this->assertEquals('CheckedOut', $reservation->fresh()->status);
    $this->assertEquals('Dirty', $this->room->fresh()->status);
});
