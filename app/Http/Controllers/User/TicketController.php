<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendee;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function download($id)
    {
        $userId = Auth::id();
        $debugTicket = Attendee::with(['orderDetail.tiket.event', 'orderDetail.order'])
            ->where('id', $id)
            ->first();
        if (!$debugTicket) {
            abort(404, 'Tiket tidak ditemukan di database.');
        }
        $orderUserId = optional(optional($debugTicket->orderDetail)->order)->user_id;
        if ($orderUserId != $userId) {
            abort(403, 'Tiket bukan milik user login. user_id tiket: ' . $orderUserId . ', user login: ' . $userId);
        }
        $ticket = $debugTicket;

        // Render view tiket ke PDF
        $pdf = Pdf::loadView('222.user.tickets.pdf', compact('ticket'));
        $filename = 'Tiket-' . $ticket->kode_tiket . '.pdf';
        return $pdf->download($filename);
    }
}
