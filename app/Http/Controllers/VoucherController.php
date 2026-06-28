<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Voucher::query()->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_voucher' => ['required', 'string', 'max:255', 'unique:voucher,kode_voucher'],
            'potongan_harga' => ['required', 'integer', 'min:0'],
            'is_aktif' => ['required', 'boolean'],
            'stok' => ['required', 'integer', 'min:0'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $voucher = Voucher::create($validated);

        return response()->json($voucher, 201);
    }

    public function show(Voucher $voucher): JsonResponse
    {
        return response()->json($voucher);
    }

    public function update(Request $request, Voucher $voucher): JsonResponse
    {
        $validated = $request->validate([
            'kode_voucher' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('voucher', 'kode_voucher')->ignore($voucher->id)],
            'potongan_harga' => ['sometimes', 'required', 'integer', 'min:0'],
            'is_aktif' => ['sometimes', 'required', 'boolean'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $voucher->update($validated);

        return response()->json($voucher);
    }

    public function destroy(Voucher $voucher): JsonResponse
    {
        $voucher->delete();

        return response()->json(['message' => 'Voucher deleted']);
    }
}
