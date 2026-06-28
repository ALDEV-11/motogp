<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Seed the orders table.
     */
    public function run(): void
    {
        Order::create([
            'user_id' => 2,
            'voucher_id' => 1,
            'total_harga' => 600000,
            'status' => 'paid',
        ]);

        Order::create([
            'user_id' => 3,
            'voucher_id' => null,
            'total_harga' => 100000,
            'status' => 'pending',
        ]);
    }
}
