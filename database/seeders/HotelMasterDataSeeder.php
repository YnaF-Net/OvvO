<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\FoodCategory;
use App\Models\FoodMenu;
use App\Models\LaundryService;

class HotelMasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Room Types
        $roomTypes = [
            [
                'name' => 'Standard Room',
                'description' => 'Kamar standar untuk tamu individu maupun pasangan. Kamar mandi dalam dengan shower.',
                'capacity' => 2,
                'breakfast_included' => false,
                'base_price' => 400000.00,
            ],
            [
                'name' => 'Deluxe Room',
                'description' => 'Kamar deluxe dengan fasilitas penunjang kenyamanan ekstra, termasuk kulkas mini.',
                'capacity' => 3,
                'breakfast_included' => true,
                'base_price' => 750000.00,
            ],
            [
                'name' => 'Superior Room',
                'description' => 'Kamar superior yang nyaman dengan King Bed, mini fridge, dan pembuat kopi.',
                'capacity' => 3,
                'breakfast_included' => true,
                'base_price' => 850000.00,
            ],
            [
                'name' => 'Studio Room',
                'description' => 'Kamar tipe studio yang dilengkapi dengan dapur kecil, living area, dan smart TV.',
                'capacity' => 2,
                'breakfast_included' => true,
                'base_price' => 950000.00,
            ],
            [
                'name' => 'Suite Room',
                'description' => 'Kamar Suite termewah dengan ruang tamu terpisah, mini bar, dan bathtub.',
                'capacity' => 4,
                'breakfast_included' => true,
                'base_price' => 2000000.00,
            ],
            [
                'name' => 'Connecting Room',
                'description' => 'Dua kamar yang terhubung dengan pintu penghubung internal, cocok untuk keluarga.',
                'capacity' => 6,
                'breakfast_included' => true,
                'base_price' => 2400000.00,
            ],
        ];

        $createdTypes = [];
        foreach ($roomTypes as $type) {
            $createdTypes[$type['name']] = RoomType::create($type);
        }

        // 2. Rooms
        $rooms = [
            // Floor 1
            ['room_number' => '101', 'room_type' => 'Standard Room', 'floor' => '1', 'status' => 'Available'],
            ['room_number' => '102', 'room_type' => 'Standard Room', 'floor' => '1', 'status' => 'Available'],
            ['room_number' => '103', 'room_type' => 'Deluxe Room', 'floor' => '1', 'status' => 'Available'],
            ['room_number' => '104', 'room_type' => 'Deluxe Room', 'floor' => '1', 'status' => 'Available'],
            ['room_number' => '105', 'room_type' => 'Superior Room', 'floor' => '1', 'status' => 'Available'],
            
            // Floor 2
            ['room_number' => '201', 'room_type' => 'Superior Room', 'floor' => '2', 'status' => 'Available'],
            ['room_number' => '202', 'room_type' => 'Studio Room', 'floor' => '2', 'status' => 'Available'],
            ['room_number' => '203', 'room_type' => 'Studio Room', 'floor' => '2', 'status' => 'Available'],
            ['room_number' => '204', 'room_type' => 'Suite Room', 'floor' => '2', 'status' => 'Available'],
            ['room_number' => '205', 'room_type' => 'Suite Room', 'floor' => '2', 'status' => 'Available'],

            // Floor 3
            ['room_number' => '301', 'room_type' => 'Connecting Room', 'floor' => '3', 'status' => 'Available'],
            ['room_number' => '302', 'room_type' => 'Connecting Room', 'floor' => '3', 'status' => 'Available'],
            ['room_number' => '303', 'room_type' => 'Standard Room', 'floor' => '3', 'status' => 'Available'],
            ['room_number' => '304', 'room_type' => 'Deluxe Room', 'floor' => '3', 'status' => 'Available'],
            ['room_number' => '305', 'room_type' => 'Superior Room', 'floor' => '3', 'status' => 'Available'],
        ];

        foreach ($rooms as $room) {
            Room::create([
                'room_number' => $room['room_number'],
                'room_type_id' => $createdTypes[$room['room_type']]->id,
                'floor' => $room['floor'],
                'status' => $room['status'],
            ]);
        }

        // 3. Food Categories
        $categories = [
            'Makanan' => ['Nasi Goreng Ayla', 'Mie Goreng Spesial', 'Sop Buntut Ayla', 'Sate Ayam Madura', 'Soto Ayam'],
            'Minuman' => ['Kopi Susu Gula Aren', 'Es Teh Manis', 'Orange Juice', 'Avocado Juice', 'Air Mineral'],
            'Dessert' => ['Pisang Goreng Keju', 'Roti Bakar Cokelat', 'Salad Buah Segar', 'Ice Cream Vanilla'],
        ];

        $prices = [
            'Nasi Goreng Ayla' => 45000.00,
            'Mie Goreng Spesial' => 40000.00,
            'Sop Buntut Ayla' => 85000.00,
            'Sate Ayam Madura' => 50000.00,
            'Soto Ayam' => 35000.00,
            'Kopi Susu Gula Aren' => 25000.00,
            'Es Teh Manis' => 15000.00,
            'Orange Juice' => 30000.00,
            'Avocado Juice' => 35000.00,
            'Air Mineral' => 10000.00,
            'Pisang Goreng Keju' => 20000.00,
            'Roti Bakar Cokelat' => 22000.00,
            'Salad Buah Segar' => 28000.00,
            'Ice Cream Vanilla' => 20000.00,
        ];

        foreach ($categories as $catName => $menus) {
            $cat = FoodCategory::create(['name' => $catName]);
            foreach ($menus as $menuName) {
                FoodMenu::create([
                    'category_id' => $cat->id,
                    'menu_name' => $menuName,
                    'price' => $prices[$menuName] ?? 25000.00,
                ]);
            }
        }

        // 4. Laundry Services
        $laundryServices = [
            ['service_name' => 'Cuci Lipat (Wash & Fold)', 'price' => 10000.00],
            ['service_name' => 'Cuci Kering (Dry Cleaning)', 'price' => 25000.00],
            ['service_name' => 'Setrika Saja (Ironing Only)', 'price' => 8000.00],
            ['service_name' => 'Premium Care (Jas/Dress)', 'price' => 50000.00],
        ];

        foreach ($laundryServices as $service) {
            LaundryService::create($service);
        }
    }
}
