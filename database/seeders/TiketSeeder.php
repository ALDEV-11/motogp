<?php

namespace Database\Seeders;

use App\Models\Tiket;
use Illuminate\Database\Seeder;

class TiketSeeder extends Seeder
{
    /**
     * Seed the tiket table.
     */
    public function run(): void
    {
        $tiket = [
            ['event_id' => 1, 'jenis_tiket' => 'Regular', 'harga' => 150000, 'kuota' => 1000],
            ['event_id' => 1, 'jenis_tiket' => 'VIP', 'harga' => 350000, 'kuota' => 200],
            ['event_id' => 1, 'jenis_tiket' => 'Student', 'harga' => 100000, 'kuota' => 300],
            ['event_id' => 1, 'jenis_tiket' => 'VVIP', 'harga' => 500000, 'kuota' => 50],
            ['event_id' => 2, 'jenis_tiket' => 'General Pass', 'harga' => 50000, 'kuota' => 1500],
            ['event_id' => 2, 'jenis_tiket' => 'Premium Pass', 'harga' => 150000, 'kuota' => 250],
        ];

        foreach ($tiket as $tiket) {
            Tiket::create($tiket);
        }
    }
}
