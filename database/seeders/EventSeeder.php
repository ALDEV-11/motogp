<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['venue_id' => 1, 'nama_event' => 'Thailand GP', 'tanggal' => '2026-03-01', 'deskripsi' => 'MotoGP Thailand 2026', 'gambar' => 'events/thailand-2026.jpg'],
            ['venue_id' => 2, 'nama_event' => 'Brazil GP', 'tanggal' => '2026-03-15', 'deskripsi' => 'MotoGP Brazil 2026', 'gambar' => 'events/brazil-2026.jpg'],
            ['venue_id' => 3, 'nama_event' => 'Americas GP', 'tanggal' => '2026-03-29', 'deskripsi' => 'MotoGP Americas 2026', 'gambar' => 'events/americas-2026.jpg'],
            ['venue_id' => 4, 'nama_event' => 'Qatar GP', 'tanggal' => '2026-04-12', 'deskripsi' => 'MotoGP Qatar 2026', 'gambar' => 'events/qatar-2026.jpg'],
            ['venue_id' => 5, 'nama_event' => 'Spanish GP', 'tanggal' => '2026-04-26', 'deskripsi' => 'MotoGP Spanyol 2026', 'gambar' => 'events/spain-2026.jpg'],
            ['venue_id' => 6, 'nama_event' => 'French GP', 'tanggal' => '2026-05-10', 'deskripsi' => 'MotoGP Prancis 2026', 'gambar' => 'events/france-2026.jpg'],
            ['venue_id' => 7, 'nama_event' => 'Catalan GP', 'tanggal' => '2026-05-24', 'deskripsi' => 'MotoGP Catalonia 2026', 'gambar' => 'events/catalunya-2026.jpg'],
            ['venue_id' => 8, 'nama_event' => 'Italian GP', 'tanggal' => '2026-06-07', 'deskripsi' => 'MotoGP Italia 2026', 'gambar' => 'events/italy-2026.jpg'],
            ['venue_id' => 9, 'nama_event' => 'Hungarian GP', 'tanggal' => '2026-06-21', 'deskripsi' => 'MotoGP Hungaria 2026', 'gambar' => 'events/hungary-2026.jpg'],
            ['venue_id' => 10, 'nama_event' => 'Czech GP', 'tanggal' => '2026-07-05', 'deskripsi' => 'MotoGP Ceko 2026', 'gambar' => 'events/czech-2026.jpg'],
            ['venue_id' => 11, 'nama_event' => 'Dutch TT', 'tanggal' => '2026-07-19', 'deskripsi' => 'MotoGP Belanda 2026', 'gambar' => 'events/assen-2026.jpg'],
            ['venue_id' => 12, 'nama_event' => 'German GP', 'tanggal' => '2026-08-02', 'deskripsi' => 'MotoGP Jerman 2026', 'gambar' => 'events/germany-2026.jpg'],
            ['venue_id' => 13, 'nama_event' => 'British GP', 'tanggal' => '2026-08-16', 'deskripsi' => 'MotoGP Inggris 2026', 'gambar' => 'events/british-2026.jpg'],
            ['venue_id' => 14, 'nama_event' => 'Aragon GP', 'tanggal' => '2026-08-30', 'deskripsi' => 'MotoGP Aragon 2026', 'gambar' => 'events/aragon-2026.jpg'],
            ['venue_id' => 15, 'nama_event' => 'San Marino GP', 'tanggal' => '2026-09-13', 'deskripsi' => 'MotoGP San Marino 2026', 'gambar' => 'events/misano-2026.jpg'],
            ['venue_id' => 16, 'nama_event' => 'Austrian GP', 'tanggal' => '2026-09-27', 'deskripsi' => 'MotoGP Austria 2026', 'gambar' => 'events/austria-2026.jpg'],
            ['venue_id' => 17, 'nama_event' => 'Japanese GP', 'tanggal' => '2026-10-11', 'deskripsi' => 'MotoGP Jepang 2026', 'gambar' => 'events/japan-2026.jpg'],
            ['venue_id' => 18, 'nama_event' => 'Indonesian GP', 'tanggal' => '2026-10-25', 'deskripsi' => 'MotoGP Indonesia 2026', 'gambar' => 'events/mandalika-2026.jpg'],
            ['venue_id' => 19, 'nama_event' => 'Australian GP', 'tanggal' => '2026-11-08', 'deskripsi' => 'MotoGP Australia 2026', 'gambar' => 'events/australia-2026.jpg'],
            ['venue_id' => 20, 'nama_event' => 'Malaysian GP', 'tanggal' => '2026-11-22', 'deskripsi' => 'MotoGP Malaysia 2026', 'gambar' => 'events/malaysia-2026.jpg'],
            ['venue_id' => 21, 'nama_event' => 'Portuguese GP', 'tanggal' => '2026-12-06', 'deskripsi' => 'MotoGP Portugal 2026', 'gambar' => 'events/portugal-2026.jpg'],
            ['venue_id' => 22, 'nama_event' => 'Valencia GP', 'tanggal' => '2026-12-20', 'deskripsi' => 'MotoGP Valencia 2026', 'gambar' => 'events/valencia-2026.jpg'],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
