<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Event::query()->with('venue')->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'venue_id' => ['required', 'exists:venue,id'],
            'nama_event' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $event = Event::create($validated);

        return response()->json($event->load('venue'), 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json($event->load('venue', 'tikets'));
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        $validated = $request->validate([
            'venue_id' => ['sometimes', 'required', 'exists:venue,id'],
            'nama_event' => ['sometimes', 'required', 'string', 'max:255'],
            'tanggal' => ['sometimes', 'required', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $event->update($validated);

        return response()->json($event->load('venue'));
    }

    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json(['message' => 'Event deleted']);
    }
}
