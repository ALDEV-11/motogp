<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Venue::query()->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_venue' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kapasitas' => ['required', 'integer', 'min:1'],
        ]);

        $venue = Venue::create($validated);

        return response()->json($venue, 201);
    }

    public function show(Venue $venue): JsonResponse
    {
        return response()->json($venue);
    }

    public function update(Request $request, Venue $venue): JsonResponse
    {
        $validated = $request->validate([
            'nama_venue' => ['sometimes', 'required', 'string', 'max:255'],
            'alamat' => ['sometimes', 'required', 'string'],
            'kapasitas' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $venue->update($validated);

        return response()->json($venue);
    }

    public function destroy(Venue $venue): JsonResponse
    {
        $venue->delete();

        return response()->json(['message' => 'Venue deleted']);
    }
}
