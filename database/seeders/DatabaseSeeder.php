<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\MuaPackage;
use App\Models\MuaSchedule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@wedding.com',
        ], [
            'name' => 'Admin Wedding',
            'password' => Hash::make('admin123'),
        ]);

        $silver = MuaPackage::updateOrCreate(['code' => 'PKT-001'], [
            'name' => 'Silver',
            'facilities' => 'Makeup + Hairdo',
            'duration_hours' => 3,
            'price' => 2500000,
            'status' => 'active',
        ]);

        $gold = MuaPackage::updateOrCreate(['code' => 'PKT-002'], [
            'name' => 'Gold',
            'facilities' => 'Makeup + Hairdo + Retouch',
            'duration_hours' => 5,
            'price' => 4000000,
            'status' => 'active',
        ]);

        $platinum = MuaPackage::updateOrCreate(['code' => 'PKT-003'], [
            'name' => 'Platinum',
            'facilities' => 'Full Day Makeup + 2 Look',
            'duration_hours' => 8,
            'price' => 6500000,
            'status' => 'promo',
        ]);

        Booking::updateOrCreate(['booking_code' => 'BK-20260305-01'], [
            'client_name' => 'Andi & Sari',
            'email' => 'andi.sari@mail.com',
            'phone' => '081234567890',
            'package_id' => $gold->id,
            'event_date' => '2026-03-05',
            'notes' => 'Request makeup natural',
            'transfer_proof_path' => 'https://images.pexels.com/photos/4386370/pexels-photo-4386370.jpeg?auto=compress&cs=tinysrgb&w=1200',
            'status' => 'confirmed',
        ]);

        Booking::updateOrCreate(['booking_code' => 'BK-20260309-02'], [
            'client_name' => 'Bima & Rina',
            'email' => 'bima.rina@mail.com',
            'phone' => '081234560001',
            'package_id' => $silver->id,
            'event_date' => '2026-03-09',
            'notes' => null,
            'transfer_proof_path' => null,
            'status' => 'new',
        ]);

        Booking::updateOrCreate(['booking_code' => 'BK-20260315-03'], [
            'client_name' => 'Nanda & Putri',
            'email' => 'nanda.putri@mail.com',
            'phone' => '081234560002',
            'package_id' => $platinum->id,
            'event_date' => '2026-03-15',
            'notes' => 'Need early makeup',
            'transfer_proof_path' => null,
            'status' => 'follow_up',
        ]);

        MuaSchedule::updateOrCreate([
            'schedule_date' => '2026-03-05',
            'schedule_time' => '08:00:00',
            'mua_name' => 'Sarah MUA',
        ], [
            'location' => 'Hotel A',
            'booking_code' => 'BK-20260305-01',
            'status' => 'scheduled',
        ]);

        MuaSchedule::updateOrCreate([
            'schedule_date' => '2026-03-09',
            'schedule_time' => '09:30:00',
            'mua_name' => 'Nina MUA',
        ], [
            'location' => 'Gedung B',
            'booking_code' => 'BK-20260309-02',
            'status' => 'scheduled',
        ]);

        MuaSchedule::updateOrCreate([
            'schedule_date' => '2026-03-15',
            'schedule_time' => '07:30:00',
            'mua_name' => 'Rika MUA',
        ], [
            'location' => 'Ballroom C',
            'booking_code' => 'BK-20260315-03',
            'status' => 'pending',
        ]);
    }
}
