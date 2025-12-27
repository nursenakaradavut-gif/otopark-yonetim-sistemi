<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Örnek bir Admin kullanıcısı oluştur
    \App\Models\User::factory()->create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'), // Şifren: password123
    ]);

    // 2. Park slotlarını oluşturan seeder'ı çağır
    $this->call([
        ParkingSlotSeeder::class,
    ]);
    }
}
