<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TiketController extends Controller
{
    public function index(): View
    {
        $tikets = Tiket::whereHas('event')->with('event')->latest()->get();
        return view('222.admin.tikets.index', compact('tikets'));
    }

    // Metode create dan edit dihapus karena menggunakan Modal di halaman index

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'jenis_tiket' => 'required|string|max:100',
            'harga' => 'required|integer|min:1',
            'kuota' => 'required|integer|min:1',
        ], [
            'event_id.required' => 'Event harus dipilih',
            'event_id.exists' => 'Event tidak valid',
            'jenis_tiket.required' => 'Jenis tiket harus diisi',
            'jenis_tiket.max' => 'Jenis tiket maksimal 100 karakter',
            'harga.required' => 'Harga harus diisi',
            'harga.integer' => 'Harga harus berupa angka',
            'harga.min' => 'Harga harus lebih dari 0',
            'kuota.required' => 'Kuota harus diisi',
            'kuota.integer' => 'Kuota harus berupa angka',
            'kuota.min' => 'Kuota harus lebih dari 0',
        ]);

        // Validasi total kuota semua tiket pada event tidak boleh melebihi kapasitas venue
        $event = \App\Models\Event::with(['venue', 'tikets'])->find($validated['event_id']);
        $totalKuotaTiket = $event->tikets->sum('kuota') + $validated['kuota'];
        if ($event && $event->venue && $totalKuotaTiket > $event->venue->kapasitas) {
            return back()->withInput()->withErrors(['kuota' => 'Total kuota semua tiket untuk event ini tidak boleh melebihi kapasitas venue ('.$event->venue->kapasitas.')']);
        }

        Tiket::create($validated);

        return redirect()->route('admin.tikets.index')->with('success', 'Tiket berhasil ditambahkan');
    }

    // Metode show dihapus karena informasi sudah lengkap di halaman index

    // Metode edit dihapus karena menggunakan Modal di halaman index

    public function update(Request $request, Tiket $tiket): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'jenis_tiket' => 'required|string|max:100',
            'harga' => 'required|integer|min:1',
            'kuota' => 'required|integer|min:1',
        ], [
            'event_id.required' => 'Event harus dipilih',
            'event_id.exists' => 'Event tidak valid',
            'jenis_tiket.required' => 'Jenis tiket harus diisi',
            'jenis_tiket.max' => 'Jenis tiket maksimal 100 karakter',
            'harga.required' => 'Harga harus diisi',
            'harga.integer' => 'Harga harus berupa angka',
            'harga.min' => 'Harga harus lebih dari 0',
            'kuota.required' => 'Kuota harus diisi',
            'kuota.integer' => 'Kuota harus berupa angka',
            'kuota.min' => 'Kuota harus lebih dari 0',
        ]);


        // Validasi total kuota semua tiket pada event tidak boleh melebihi kapasitas venue (kecuali tiket yang sedang diedit)
        $event = \App\Models\Event::with(['venue', 'tikets'])->find($validated['event_id']);
        $totalKuotaTiket = $event->tikets->where('id', '!=', $tiket->id)->sum('kuota') + $validated['kuota'];
        if ($event && $event->venue && $totalKuotaTiket > $event->venue->kapasitas) {
            return back()->withInput()->withErrors(['kuota' => 'Total kuota semua tiket untuk event ini tidak boleh melebihi kapasitas venue ('.$event->venue->kapasitas.')']);
        }

        $tiket->update($validated);

        return redirect()->route('admin.tikets.index')->with('success', 'Tiket berhasil diperbarui');
    }

    public function destroy(Tiket $tiket): RedirectResponse
    {
        $tiket->delete();
        return redirect()->route('admin.tikets.index')->with('success', 'Tiket berhasil dihapus');
    }
}
