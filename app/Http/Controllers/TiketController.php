<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Tiket::query()->with('event')->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:event,id'],
            'jenis_tiket' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'kuota' => ['required', 'integer', 'min:0'],
        ]);

        $tiket = Tiket::create($validated);

        return response()->json($tiket->load('event'), 201);
    }

    public function show(Tiket $tiket): JsonResponse
    {
        return response()->json($tiket->load('event'));
    }

    public function update(Request $request, Tiket $tiket): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => ['sometimes', 'required', 'exists:event,id'],
            'jenis_tiket' => ['sometimes', 'required', 'string', 'max:255'],
            'harga' => ['sometimes', 'required', 'integer', 'min:0'],
            'kuota' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $tiket->update($validated);

        return response()->json($tiket->load('event'));
    }

    public function destroy(Tiket $tiket): JsonResponse
    {
        $tiket->delete();

        return response()->json(['message' => 'Tiket deleted']);
    }
}
