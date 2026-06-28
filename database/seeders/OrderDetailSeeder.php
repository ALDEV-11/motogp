<?php

namespace Database\Seeders;

use App\Models\OrderDetail;
use Illuminate\Database\Seeder;

class OrderDetailSeeder extends Seeder
{
    /**
     * Seed the order_detail table.
     */
    public function run(): void
    {
        OrderDetail::create([
            'order_id' => 1,
            'tiket_id' => 1,
            'qty' => 2,
            'subtotal' => 300000,
        ]);

        OrderDetail::create([
            'order_id' => 1,
            'tiket_id' => 2,
            'qty' => 1,
            'subtotal' => 350000,
        ]);

        OrderDetail::create([
            'order_id' => 2,
            'tiket_id' => 3,
            'qty' => 2,
            'subtotal' => 100000,
        ]);
    }
}
