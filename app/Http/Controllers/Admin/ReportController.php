<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan admin
     */
    public function index()
    {
        // 1. Laporan Transaksi (Semua Order)
        $orders = Order::with(['user', 'voucher'])->latest()->paginate(10);

        // 2. Laporan Tiket Terjual per Event
        $eventReports = DB::table('event')
            ->leftJoin('tiket', 'event.id', '=', 'tiket.event_id')
            ->leftJoin('order_detail', 'tiket.id', '=', 'order_detail.tiket_id')
            ->leftJoin('orders', 'order_detail.order_id', '=', 'orders.id')
            ->select(
                'event.nama_event',
                DB::raw('COUNT(order_detail.id) as total_tiket'),
                DB::raw('SUM(order_detail.subtotal) as total_pendapatan')
            )
            ->whereIn('orders.status', ['paid', 'completed'])
            ->groupBy('event.id', 'event.nama_event')
            ->get();

        return view('222.admin.reports.index', compact('orders', 'eventReports'));
    }

    public function exportExcel()
    {
        $orders = Order::with(['user', 'voucher'])->latest()->get();
        $filename = "laporan_penjualan_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Order', 'User', 'Total Harga', 'Voucher', 'Status', 'Tanggal']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
                    $order->user->name ?? 'User dihapus',
                    $order->total_harga,
                    $order->voucher->kode_voucher ?? '-',
                    ucfirst($order->status),
                    $order->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $orders = Order::with(['user', 'voucher'])->latest()->get();
        
        $eventReports = DB::table('event')
            ->leftJoin('tiket', 'event.id', '=', 'tiket.event_id')
            ->leftJoin('order_detail', 'tiket.id', '=', 'order_detail.tiket_id')
            ->leftJoin('orders', 'order_detail.order_id', '=', 'orders.id')
            ->select(
                'event.nama_event',
                DB::raw('COUNT(order_detail.id) as total_tiket'),
                DB::raw('SUM(order_detail.subtotal) as total_pendapatan')
            )
            ->whereIn('orders.status', ['paid', 'completed'])
            ->groupBy('event.id', 'event.nama_event')
            ->get();

        return view('222.admin.reports.export_pdf', compact('orders', 'eventReports'));
    }
}
