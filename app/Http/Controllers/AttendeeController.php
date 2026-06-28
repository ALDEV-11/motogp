<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendeeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Attendee::query()->with('orderDetail')->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_detail_id' => ['required', 'exists:order_detail,id'],
            'kode_tiket' => ['required', 'string', 'max:255', 'unique:attendee,kode_tiket'],
            'barcode_image' => ['required', 'string', 'max:255'],
            'status_checkin' => ['required', Rule::in(['belum', 'sudah'])],
            'waktu_checkin' => ['nullable', 'date'],
        ]);

        $attendee = Attendee::create($validated);

        return response()->json($attendee->load('orderDetail'), 201);
    }

    public function show(Attendee $attendee): JsonResponse
    {
        return response()->json($attendee->load('orderDetail'));
    }

    public function update(Request $request, Attendee $attendee): JsonResponse
    {
        $validated = $request->validate([
            'order_detail_id' => ['sometimes', 'required', 'exists:order_detail,id'],
            'kode_tiket' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('attendee', 'kode_tiket')->ignore($attendee->id)],
            'barcode_image' => ['sometimes', 'required', 'string', 'max:255'],
            'status_checkin' => ['sometimes', 'required', Rule::in(['belum', 'sudah'])],
            'waktu_checkin' => ['nullable', 'date'],
        ]);

        $attendee->update($validated);

        return response()->json($attendee->load('orderDetail'));
    }

    public function destroy(Attendee $attendee): JsonResponse
    {
        $attendee->delete();

        return response()->json(['message' => 'Attendee deleted']);
    }
}
