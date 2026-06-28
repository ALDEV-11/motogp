<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    /**
     * Tampilkan daftar voucher yang aktif
     */
    public function index()
    {
        $now = now();
        $vouchers = Voucher::where('is_aktif', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('tanggal_mulai')
                      ->orWhere('tanggal_mulai', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('tanggal_berakhir')
                      ->orWhere('tanggal_berakhir', '>=', $now);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('222.user.vouchers.index', [
            'vouchers' => $vouchers
        ]);
    }

    /**
     * Validasi voucher via AJAX
     */
    public function validate(Request $request)
    {
        $request->validate([
            'kode_voucher' => 'required|string',
        ]);

        $kodeVoucher = strtoupper($request->kode_voucher);
        
        // Cari voucher
        $voucher = Voucher::where('kode_voucher', $kodeVoucher)->first();

        // Voucher tidak ditemukan
        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher tidak ditemukan',
                'voucher' => null,
            ], 404);
        }

        // Voucher tidak aktif
        if (!$voucher->is_aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah tidak aktif',
                'voucher' => null,
            ], 400);
        }

        // Stok voucher habis
        if ($voucher->stok <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Stok voucher habis',
                'voucher' => null,
            ], 400);
        }

        // Cek masa berlaku voucher
        $now = now();
        if ($voucher->tanggal_mulai && $voucher->tanggal_mulai->isFuture()) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher belum dapat digunakan',
                'voucher' => null,
            ], 400);
        }

        if ($voucher->tanggal_berakhir && $voucher->tanggal_berakhir->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah kadaluarsa',
                'voucher' => null,
            ], 400);
        }

        // Voucher valid
        return response()->json([
            'success' => true,
            'message' => 'Voucher berhasil digunakan',
            'voucher' => [
                'id' => $voucher->id,
                'kode_voucher' => $voucher->kode_voucher,
                'potongan_harga' => $voucher->potongan_harga,
                'stok' => $voucher->stok,
            ],
        ], 200);
    }
}
