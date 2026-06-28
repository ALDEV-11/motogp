<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CheckinController extends Controller
{
    /**
     * Dashboard Ringkasan (Real-time Stats)
     */
    public function dashboard()
    {
        $stats = [
            'total_tiket' => Attendee::count(),
            'sudah_checkin' => Attendee::where('status_checkin', 'sudah')->count(),
            'belum_checkin' => Attendee::where('status_checkin', 'belum')->count(),
            'persentase_hadir' => Attendee::count() > 0 ? round((Attendee::where('status_checkin', 'sudah')->count() / Attendee::count()) * 100, 2) : 0,
        ];

        // Ambil 5 check-in terbaru yang memiliki data lengkap
        $recent_checkins = Attendee::with(['orderDetail.tiket.event', 'orderDetail.order.user'])
            ->where('status_checkin', 'sudah')
            ->whereHas('orderDetail.order.user')
            ->whereHas('orderDetail.tiket.event')
            ->orderBy('waktu_checkin', 'desc')
            ->take(5)
            ->get();

        return view('222.petugas.dashboard', compact('stats', 'recent_checkins'));
    }

    /**
     * Check-in Manual (Pencarian Nama/ID)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $attendees = Attendee::with(['orderDetail.tiket.event', 'orderDetail.order.user'])
            ->whereHas('orderDetail.order.user')
            ->whereHas('orderDetail.tiket.event')
            ->when($search, function ($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('kode_tiket', 'LIKE', "%{$search}%")
                      ->orWhereHas('orderDetail.order.user', function ($sq) use ($search) {
                          $sq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                      });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('222.petugas.checkin.index', compact('attendees', 'search'));
    }

    /**
     * Daftar Kehadiran (Attendance List)
     */
    public function attendance(Request $request)
    {
        $status = $request->input('status', 'semua');
        
        $attendees = Attendee::with(['orderDetail.tiket.event', 'orderDetail.order.user'])
            ->whereHas('orderDetail.order.user')
            ->whereHas('orderDetail.tiket.event')
            ->when($status !== 'semua', function ($query) use ($status) {
                return $query->where('status_checkin', $status);
            })
            ->orderBy('waktu_checkin', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('222.petugas.checkin.attendance', compact('attendees', 'status'));
    }

    /**
     * Get check-in statistics (Ajax)
     */
    public function statistics()
    {
        $stats = [
            'total_tiket' => Attendee::count(),
            'sudah_checkin' => Attendee::where('status_checkin', 'sudah')->count(),
            'belum_checkin' => Attendee::where('status_checkin', 'belum')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Halaman Scan QR Code (Kamera)
     */
    public function scan()
    {
        return view('222.petugas.checkin.scan');
    }

    /**
     * Validasi Scan QR Code (Ajax)
     */
    public function validateScan(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|string',
        ]);

        $kodeTicket = strtoupper($request->kode_tiket);
        $attendee = Attendee::where('kode_tiket', $kodeTicket)
            ->with(['orderDetail.tiket.event', 'orderDetail.order.user'])
            ->first();

        if (!$attendee) {
            return response()->json(['success' => false, 'message' => 'Kode tiket tidak valid']);
        }

        if ($attendee->status_checkin === 'sudah') {
            return response()->json([
                'success' => false,
                'message' => 'Tiket sudah digunakan pada ' . $attendee->waktu_checkin->format('H:i'),
                'data' => [
                    'nama' => $attendee->orderDetail->order->user->name,
                    'event' => $attendee->orderDetail->tiket->event->nama_event
                ]
            ]);
        }

        $attendee->update([
            'status_checkin' => 'sudah',
            'waktu_checkin' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-in Berhasil!',
            'data' => [
                'nama' => $attendee->orderDetail->order->user->name,
                'event' => $attendee->orderDetail->tiket->event->nama_event,
                'jenis_tiket' => $attendee->orderDetail->tiket->jenis_tiket,
                'waktu' => now()->format('H:i:s'),
                'tanggal' => now()->format('d M Y')
            ]
        ]);
    }

    /**
     * Proses Check-in (Manual dari List)
     */
    public function processCheckin(Request $request, $id)
    {
        $attendee = Attendee::findOrFail($id);

        if ($attendee->status_checkin === 'sudah') {
            return back()->with('error', 'Tiket ini sudah digunakan pada ' . $attendee->waktu_checkin->format('d M Y H:i'));
        }

        $attendee->update([
            'status_checkin' => 'sudah',
            'waktu_checkin' => now(),
        ]);

        return back()->with('success', 'Check-in berhasil untuk ' . $attendee->orderDetail->order->user->name);
    }
}
