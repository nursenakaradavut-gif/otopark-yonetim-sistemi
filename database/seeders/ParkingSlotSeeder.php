<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParkingSlot;
use Illuminate\Support\Facades\DB; // Bu satırı eklemeyi unutma!

class ParkingSlotSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Yabancı anahtar kontrollerini kapat
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. Tabloyu temizle
        ParkingSlot::truncate();

        // 3. Kontrolleri geri aç
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 4. Slotları oluştur
        for ($i = 1; $i <= 12; $i++) {
            ParkingSlot::create([
                'slot_number' => 'A-' . $i,
                'floor' => 1,
                'status' => 'available',
            ]);
        }
    }
}