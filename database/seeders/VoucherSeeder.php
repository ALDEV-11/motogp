<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $vouchers = [
            [
                'kode_voucher' => 'MANDALIKA2026',
                'potongan_harga' => 100000,
                'is_aktif' => true,
                'stok' => 50,
            ],
            [
                'kode_voucher' => 'MOTOGP_DISKON',
                'potongan_harga' => 75000,
                'is_aktif' => true,
                'stok' => 200,
            ],
            [
                'kode_voucher' => 'EARLYBIRD',
                'potongan_harga' => 150000,
                'is_aktif' => false,
                'stok' => 20,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::create($voucher);
        }
    }
}