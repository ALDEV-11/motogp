<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $heros = HeroSection::orderBy('order', 'asc')->paginate(10);
        return view('222.admin.heros.index', compact('heros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('222.admin.heros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('heroes', 'public');
        }

        HeroSection::create($validated);

        return redirect()->route('admin.heros.index')
            ->with('success', 'Hero section berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HeroSection $hero)
    {
        return view('222.admin.heros.edit', compact('hero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HeroSection $hero)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'is_active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($hero->image && \Storage::disk('public')->exists($hero->image)) {
                \Storage::disk('public')->delete($hero->image);
            }
            $validated['image'] = $request->file('image')->store('heroes', 'public');
        }

        $hero->update($validated);

        return redirect()->route('admin.heros.index')
            ->with('success', 'Hero section berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSection $hero)
    {
        // Hapus gambar lama jika ada
        if ($hero->image && \Storage::disk('public')->exists($hero->image)) {
            \Storage::disk('public')->delete($hero->image);
        }

        $hero->delete();

        return redirect()->route('admin.heros.index')
            ->with('success', 'Hero section berhasil dihapus');
    }
}
