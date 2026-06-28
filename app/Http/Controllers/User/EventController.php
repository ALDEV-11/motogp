<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Tampilkan daftar semua event
     */
    public function index()
    {
        $events = Event::with('venue')
            ->whereHas('venue')
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->get();
        return view('222.user.events.index', compact('events'));
    }

    /**
     * Tampilkan detail event dan tiket yang tersedia
     */
    public function show($id)
    {
        $event = Event::with(['venue', 'tikets'])->findOrFail($id);
        return view('222.user.events.show', compact('event'));
    }
}
