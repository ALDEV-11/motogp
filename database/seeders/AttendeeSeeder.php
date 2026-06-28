<?php

namespace Database\Seeders;

use App\Models\Attendee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AttendeeSeeder extends Seeder
{
    /**
     * Seed the attendee table.
     */
    public function run(): void
    {
        // Attendees untuk order_detail 1 (qty 2)
        Attendee::create([
            'order_detail_id' => 1,
            'kode_tiket' => strtoupper('TKT-' . Str::random(8)),
            'barcode_image' => 'barcodes/' . Str::uuid() . '.png',
            'status_checkin' => 'sudah',
            'waktu_checkin' => now(),
        ]);

        Attendee::create([
            'order_detail_id' => 1,
            'kode_tiket' => strtoupper('TKT-' . Str::random(8)),
            'barcode_image' => 'barcodes/' . Str::uuid() . '.png',
            'status_checkin' => 'belum',
            'waktu_checkin' => null,
        ]);

        // Attendees untuk order_detail 2 (qty 1)
        Attendee::create([
            'order_detail_id' => 2,
            'kode_tiket' => strtoupper('TKT-' . Str::random(8)),
            'barcode_image' => 'barcodes/' . Str::uuid() . '.png',
            'status_checkin' => 'belum',
            'waktu_checkin' => null,
        ]);

        // Attendees untuk order_detail 3 (qty 2)
        Attendee::create([
            'order_detail_id' => 3,
            'kode_tiket' => strtoupper('TKT-' . Str::random(8)),
            'barcode_image' => 'barcodes/' . Str::uuid() . '.png',
            'status_checkin' => 'belum',
            'waktu_checkin' => null,
        ]);

        Attendee::create([
            'order_detail_id' => 3,
            'kode_tiket' => strtoupper('TKT-' . Str::random(8)),
            'barcode_image' => 'barcodes/' . Str::uuid() . '.png',
            'status_checkin' => 'belum',
            'waktu_checkin' => null,
        ]);
    }
}
