<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('venue')->whereHas('venue')->latest()->get();
        $venues = Venue::all();
        return view('222.admin.events.index', compact('events', 'venues'));
    }

    // Metode create dan edit dihapus karena menggunakan Modal di halaman index

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_event' => 'required|string|max:255|unique:event,nama_event',
            'venue_id' => 'required|exists:venue,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'deskripsi' => 'required|string|max:1000',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_event.required' => 'Nama event harus diisi',
            'nama_event.unique' => 'Nama event sudah terdaftar',
            'venue_id.required' => 'Venue harus dipilih',
            'venue_id.exists' => 'Venue tidak valid',
            'tanggal.required' => 'Tanggal event harus diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
            'tanggal.after_or_equal' => 'Tanggal event harus hari ini atau lebih',
            'deskripsi.required' => 'Deskripsi harus diisi',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('events', $filename, 'public');
            $validated['gambar'] = $path;
        }

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan');
    }

    // Metode show dan edit dihapus karena menggunakan Modal di halaman index

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'nama_event' => 'required|string|max:255|unique:event,nama_event,' . $event->id,
            'venue_id' => 'required|exists:venue,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'deskripsi' => 'required|string|max:1000',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_event.required' => 'Nama event harus diisi',
            'nama_event.unique' => 'Nama event sudah terdaftar',
            'venue_id.required' => 'Venue harus dipilih',
            'venue_id.exists' => 'Venue tidak valid',
            'tanggal.required' => 'Tanggal event harus diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
            'tanggal.after_or_equal' => 'Tanggal event harus hari ini atau lebih',
            'deskripsi.required' => 'Deskripsi harus diisi',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($event->gambar) {
                Storage::disk('public')->delete($event->gambar);
            }

            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('events', $filename, 'public');
            $validated['gambar'] = $path;
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus');
    }
}
