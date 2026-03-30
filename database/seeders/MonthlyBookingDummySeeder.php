<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\MuaPackage;
use Illuminate\Database\Seeder;

class MonthlyBookingDummySeeder extends Seeder
{
    public function run(): void
    {
        $silver = MuaPackage::firstOrCreate([
            'code' => 'PKT-001',
        ], [
            'name' => 'Silver',
            'facilities' => 'Makeup + Hairdo',
            'duration_hours' => 3,
            'price' => 2500000,
            'status' => 'active',
        ]);

        $gold = MuaPackage::firstOrCreate([
            'code' => 'PKT-002',
        ], [
            'name' => 'Gold',
            'facilities' => 'Makeup + Hairdo + Retouch',
            'duration_hours' => 5,
            'price' => 4000000,
            'status' => 'active',
        ]);

        $platinum = MuaPackage::firstOrCreate([
            'code' => 'PKT-003',
        ], [
            'name' => 'Platinum',
            'facilities' => 'Full Day Makeup + 2 Look',
            'duration_hours' => 8,
            'price' => 6500000,
            'status' => 'promo',
        ]);

        $items = [
            ['BK-20260203-01', 'Dewi & Arif', 'dewi.arif@mail.com', '081231110001', $silver->id, '2026-02-03', 'new', null],
            ['BK-20260212-02', 'Sinta & Bayu', 'sinta.bayu@mail.com', '081231110002', $gold->id, '2026-02-12', 'confirmed', 'https://images.pexels.com/photos/4386370/pexels-photo-4386370.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['BK-20260224-03', 'Nabila & Dimas', 'nabila.dimas@mail.com', '081231110003', $platinum->id, '2026-02-24', 'follow_up', null],
            ['BK-20260212-04', 'Rizky & Alma', 'rizky.alma@mail.com', '081231110007', $silver->id, '2026-02-12', 'new', null],
            ['BK-20260212-05', 'Fajar & Intan', 'fajar.intan@mail.com', '081231110008', $gold->id, '2026-02-12', 'confirmed', 'https://images.pexels.com/photos/4386431/pexels-photo-4386431.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['BK-20260212-06', 'Yusuf & Karin', 'yusuf.karin@mail.com', '081231110009', $platinum->id, '2026-02-12', 'follow_up', null],
            ['BK-20260224-07', 'Hadi & Nisa', 'hadi.nisa@mail.com', '081231110010', $gold->id, '2026-02-24', 'confirmed', 'https://images.pexels.com/photos/4386321/pexels-photo-4386321.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['BK-20260203-08', 'Rama & Tiara', 'rama.tiara@mail.com', '081231110011', $silver->id, '2026-02-03', 'new', null],
            ['BK-20260305-01', 'Andi & Sari', 'andi.sari@mail.com', '081234567890', $gold->id, '2026-03-05', 'confirmed', 'https://images.pexels.com/photos/4386370/pexels-photo-4386370.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['BK-20260314-02', 'Bima & Rina', 'bima.rina@mail.com', '081234560001', $silver->id, '2026-03-14', 'new', null],
            ['BK-20260326-03', 'Nanda & Putri', 'nanda.putri@mail.com', '081234560002', $platinum->id, '2026-03-26', 'follow_up', null],
            ['BK-20260402-01', 'Raka & Laila', 'raka.laila@mail.com', '081231110004', $gold->id, '2026-04-02', 'confirmed', 'https://images.pexels.com/photos/4386417/pexels-photo-4386417.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['BK-20260411-02', 'Reno & Kania', 'reno.kania@mail.com', '081231110005', $silver->id, '2026-04-11', 'new', null],
            ['BK-20260423-03', 'Yoga & Farah', 'yoga.farah@mail.com', '081231110006', $platinum->id, '2026-04-23', 'follow_up', null],
        ];

        foreach ($items as [$code, $client, $email, $phone, $packageId, $eventDate, $status, $transferProofPath]) {
            Booking::updateOrCreate([
                'booking_code' => $code,
            ], [
                'client_name' => $client,
                'email' => $email,
                'phone' => $phone,
                'package_id' => $packageId,
                'event_date' => $eventDate,
                'notes' => 'Dummy seeder monthly booking',
                'transfer_proof_path' => $transferProofPath,
                'status' => $status,
            ]);
        }
    }
}
