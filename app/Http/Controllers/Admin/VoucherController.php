<?php

namespace App\Http\Controllers\Admin;

use App\Models\Voucher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vouchers = Voucher::latest()->get();
        return view('222.admin.vouchers.index', compact('vouchers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_voucher' => 'required|string|max:255|unique:voucher,kode_voucher',
            'potongan_harga' => 'required|integer|min:0',
            'is_aktif' => 'required|boolean',
            'stok' => 'required|integer|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ], [
            'kode_voucher.required' => 'Kode voucher harus diisi',
            'kode_voucher.unique' => 'Kode voucher sudah terdaftar',
            'potongan_harga.required' => 'Potongan harga harus diisi',
            'potongan_harga.integer' => 'Potongan harga harus berupa angka',
            'is_aktif.required' => 'Status aktif harus dipilih',
            'stok.required' => 'Stok harus diisi',
            'stok.integer' => 'Stok harus berupa angka',
            'stok.min' => 'Stok minimal 0',
        ]);

        Voucher::create($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Voucher $voucher)
    {
        $validated = $request->validate([
            'kode_voucher' => ['required', 'string', 'max:255', Rule::unique('voucher', 'kode_voucher')->ignore($voucher->id)],
            'potongan_harga' => 'required|integer|min:0',
            'is_aktif' => 'required|boolean',
            'stok' => 'required|integer|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ], [
            'kode_voucher.required' => 'Kode voucher harus diisi',
            'kode_voucher.unique' => 'Kode voucher sudah terdaftar',
            'potongan_harga.required' => 'Potongan harga harus diisi',
            'potongan_harga.integer' => 'Potongan harga harus berupa angka',
            'is_aktif.required' => 'Status aktif harus dipilih',
            'stok.required' => 'Stok harus diisi',
            'stok.integer' => 'Stok harus berupa angka',
            'stok.min' => 'Stok minimal 0',
        ]);

        $voucher->update($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus!');
    }
}
