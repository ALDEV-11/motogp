<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanupEvents extends Command
{
    protected $signature = 'app:cleanup-events';
    protected $description = 'Menghapus otomatis event dan tiket yang tanggalnya sudah lewat';

    public function handle()
    {
        $today = now()->toDateString();
        
        // 1. Hapus Event yang sudah lewat
        $pastEvents = Event::where('tanggal', '<', $today)->get();
        $eventCount = $pastEvents->count();
        
        foreach ($pastEvents as $event) {
            $event->delete(); // Ini akan memicu cascade delete tiket di model Event
        }

        // 2. Bersihkan Tiket yang event-nya sudah terhapus (antisipasi input manual/SQL)
        $orphanedTikets = Tiket::whereHas('event', function($query) {
            // Karena default query hanya mencari yang aktif, 
            // kita cari tiket yang event-nya TIDAK ditemukan di daftar aktif
        }, '<', 1)->get();
        
        // Cara yang lebih pasti: cari tiket yang event-nya ada di trash
        $trashTikets = Tiket::whereHas('event', function($q) {
            $q->onlyTrashed();
        })->get();

        $tiketCount = $trashTikets->count();
        foreach ($trashTikets as $tiket) {
            $tiket->delete();
        }
        
        $this->info("Pembersihan selesai:");
        $this->info("- Event dihapus: {$eventCount}");
        $this->info("- Tiket dihapus: {$tiketCount}");
        
        Log::info("CleanupEvents: {$eventCount} event dan {$tiketCount} tiket dibersihkan pada {$today}.");

        return Command::SUCCESS;
    }
}
