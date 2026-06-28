<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    /**
     * Tampilkan halaman check-in dengan scanner barcode
     */
    public function index()
    {
        return view('222.admin.checkin.index');
    }

    /**
     * Validasi barcode dan update status check-in
     */
    public function validate(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|string',
        ]);

        $kodeTicket = strtoupper($request->kode_tiket);

        // Cari attendee dengan kode tiket
        $attendee = Attendee::where('kode_tiket', $kodeTicket)
            ->with('orderDetail.tiket.event', 'orderDetail.order.user')
            ->first();

        // Kode tiket tidak ditemukan
        if (!$attendee) {
            return response()->json([
                'success' => false,
                'message' => 'Kode tiket tidak valid',
                'data' => null,
            ], 404);
        }

        // Tiket sudah di-check-in
        if ($attendee->status_checkin === 'sudah') {
            return response()->json([
                'success' => false,
                'message' => 'Tiket sudah digunakan',
                'data' => [
                    'kode_tiket' => $attendee->kode_tiket,
                    'event' => [
                        'nama_event' => $attendee->orderDetail->tiket->event->nama_event,
                    ],
                    'tiket' => [
                        'jenis_tiket' => $attendee->orderDetail->tiket->jenis_tiket,
                    ],
                    'order_user' => [
                        'name' => $attendee->orderDetail->order->user->name,
                    ],
                    'status_checkin' => 'Sudah Check-in',
                    'waktu_checkin_formatted' => $attendee->waktu_checkin?->format('d M Y H:i:s'),
                ],
            ], 400);
        }

        // Tiket valid dan belum check-in - lakukan check-in
        $attendee->update([
            'status_checkin' => 'sudah',
            'waktu_checkin' => now(),
        ]);

        // Refresh attendee untuk mendapatkan waktu_checkin yang baru diupdate
        $attendee->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Check-in berhasil!',
            'data' => [
                'kode_tiket' => $attendee->kode_tiket,
                'event' => [
                    'nama_event' => $attendee->orderDetail->tiket->event->nama_event,
                ],
                'tiket' => [
                    'jenis_tiket' => $attendee->orderDetail->tiket->jenis_tiket,
                ],
                'order_user' => [
                    'name' => $attendee->orderDetail->order->user->name,
                ],
                'status_checkin' => 'Sudah Check-in',
                'waktu_checkin_formatted' => $attendee->waktu_checkin->format('d M Y H:i:s'),
            ],
        ], 200);
    }

    /**
     * Get check-in statistics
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
}
