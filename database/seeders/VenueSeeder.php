<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        $venues = [
            ['nama_venue' => 'Chang International Circuit', 'alamat' => 'Thailand', 'kapasitas' => 80000],
            ['nama_venue' => 'Autódromo Internacional Ayrton Senna', 'alamat' => 'Brazil', 'kapasitas' => 0],
            ['nama_venue' => 'Circuit of the Americas', 'alamat' => 'USA', 'kapasitas' => 120000],
            ['nama_venue' => 'Lusail International Circuit', 'alamat' => 'Qatar', 'kapasitas' => 50000],
            ['nama_venue' => 'Circuito de Jerez-Angel Nieto', 'alamat' => 'Spain', 'kapasitas' => 125000],
            ['nama_venue' => 'Le Mans Circuit', 'alamat' => 'France', 'kapasitas' => 100000],
            ['nama_venue' => 'Circuit de Barcelona-Catalunya', 'alamat' => 'Spain', 'kapasitas' => 140000],
            ['nama_venue' => 'Autodromo Internazionale del Mugello', 'alamat' => 'Italy', 'kapasitas' => 120000],
            ['nama_venue' => 'Balaton Park Circuit', 'alamat' => 'Hungary', 'kapasitas' => 0],
            ['nama_venue' => 'Automotodrom Brno', 'alamat' => 'Czechia', 'kapasitas' => 140000],
            ['nama_venue' => 'TT Circuit Assen', 'alamat' => 'Netherlands', 'kapasitas' => 105000],
            ['nama_venue' => 'Sachsenring Circuit', 'alamat' => 'Germany', 'kapasitas' => 95000],
            ['nama_venue' => 'Silverstone Circuit', 'alamat' => 'United Kingdom', 'kapasitas' => 115000],
            ['nama_venue' => 'MotorLand Aragon', 'alamat' => 'Spain', 'kapasitas' => 110000],
            ['nama_venue' => 'Misano World Circuit Marco Simoncelli', 'alamat' => 'Italy', 'kapasitas' => 90000],
            ['nama_venue' => 'Red Bull Ring-Spielberg', 'alamat' => 'Austria', 'kapasitas' => 95000],
            ['nama_venue' => 'Mobility Resort Motegi', 'alamat' => 'Japan', 'kapasitas' => 100000],
            ['nama_venue' => 'Pertamina Mandalika International Circuit', 'alamat' => 'Indonesia', 'kapasitas' => 195000],
            ['nama_venue' => 'Phillip Island Grand Prix Circuit', 'alamat' => 'Australia', 'kapasitas' => 50000],
            ['nama_venue' => 'PETRONAS Sepang International Circuit', 'alamat' => 'Malaysia', 'kapasitas' => 130000],
            ['nama_venue' => 'Autódromo Internacional do Algarve', 'alamat' => 'Portugal', 'kapasitas' => 100000],
            ['nama_venue' => 'Circuit Ricardo Tormo', 'alamat' => 'Spain', 'kapasitas' => 150000],
        ];

        foreach ($venues as $venue) {
            Venue::create($venue);
        }
    }
}
