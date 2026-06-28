<?php

namespace App\Http\Controllers\Admin;

use App\Models\Venue;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VenueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $venues = Venue::latest()->get();
        return view('222.admin.venues.index', compact('venues'));
    }

    // Metode create dan edit dihapus karena menggunakan Modal di halaman index

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_venue' => 'required|string|max:255|unique:venue,nama_venue',
            'alamat' => 'required|string|max:500',
            'kapasitas' => 'required|integer|min:1|max:999999',
        ], [
            'nama_venue.required' => 'Nama venue harus diisi',
            'nama_venue.unique' => 'Nama venue sudah terdaftar',
            'alamat.required' => 'Alamat harus diisi',
            'kapasitas.required' => 'Kapasitas harus diisi',
            'kapasitas.integer' => 'Kapasitas harus berupa angka',
            'kapasitas.min' => 'Kapasitas minimal 1',
        ]);

        Venue::create($validated);

        return redirect()->route('admin.venues.index')
            ->with('success', 'Venue berhasil ditambahkan!');
    }

    // Metode show dan edit dihapus karena menggunakan Modal di halaman index

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venue $venue)
    {
        $validated = $request->validate([
            'nama_venue' => 'required|string|max:255|unique:venue,nama_venue,' . $venue->id,
            'alamat' => 'required|string|max:500',
            'kapasitas' => 'required|integer|min:1|max:999999',
        ], [
            'nama_venue.required' => 'Nama venue harus diisi',
            'nama_venue.unique' => 'Nama venue sudah terdaftar',
            'alamat.required' => 'Alamat harus diisi',
            'kapasitas.required' => 'Kapasitas harus diisi',
            'kapasitas.integer' => 'Kapasitas harus berupa angka',
            'kapasitas.min' => 'Kapasitas minimal 1',
        ]);

        $venue->update($validated);

        return redirect()->route('admin.venues.index')
            ->with('success', 'Venue berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venue $venue)
    {
        $venue->delete();

        return redirect()->route('admin.venues.index')
            ->with('success', 'Venue berhasil dihapus!');
    }
}
