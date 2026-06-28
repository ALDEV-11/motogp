<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Tampilkan daftar semua order
     */
    public function index(Request $request)
    {
        $query = Order::with([
            'orderDetails.tiket' => function($query) {
                $query->withTrashed()->with(['event' => function($q) {
                    $q->withTrashed();
                }]);
            },
            'user',
            'voucher',
            'attendees'
        ]);

        // Filter berdasarkan status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search berdasarkan nomor order atau user
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereAny(['id'], 'like', "%$search%")
                  ->orWhereHas('user', function ($subQ) use ($search) {
                      $subQ->where('name', 'like', "%$search%")
                           ->orWhere('email', 'like', "%$search%");
                  });
            });
        }

        $orders = $query->latest()->get();

        return view('222.admin.orders.index', compact('orders'));
    }

    /**
     * Tampilkan detail order
     */
    public function show($orderId)
    {
        $order = Order::with([
            'orderDetails.tiket' => function($query) {
                $query->withTrashed()->with(['event' => function($q) {
                    $q->withTrashed();
                }]);
            },
            'user',
            'voucher',
            'attendees'
        ])->findOrFail($orderId);

        return view('222.admin.orders.show', compact('order'));
    }

    /**
     * Update status order
     */
    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled',
        ]);

        $order = Order::findOrFail($orderId);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Generate tiket & barcode jika status berubah menjadi 'paid' dan sebelumnya bukan 'paid'
        if ($oldStatus !== 'paid' && $request->status === 'paid') {
            // Pastikan library Picqer sudah di-install
            if (!class_exists('Picqer\Barcode\BarcodeGeneratorPNG')) {
                throw new \Exception('Library picqer/php-barcode-generator belum di-install. Jalankan: composer require picqer/php-barcode-generator');
            }

            $order->load('orderDetails');
            foreach ($order->orderDetails as $orderDetail) {
                $qty = $orderDetail->qty;
                for ($i = 0; $i < $qty; $i++) {
                    // Generate kode tiket unik
                    $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
                    $kodeTiket = 'TKT-' . $order->id . '-' . $random;

                    // Generate barcode PNG (CODE128)
                    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                    $barcodeData = $generator->getBarcode($kodeTiket, $generator::TYPE_CODE_128);

                    // Simpan file barcode ke storage/app/public/barcodes
                    $barcodeDir = storage_path('app/public/barcodes');
                    if (!file_exists($barcodeDir)) {
                        mkdir($barcodeDir, 0775, true);
                    }
                    $barcodeFile = 'TKT-' . $order->id . '-' . $random . '.png';
                    $barcodePath = $barcodeDir . '/' . $barcodeFile;
                    file_put_contents($barcodePath, $barcodeData);

                    // Simpan ke tabel attendee
                    \App\Models\Attendee::create([
                        'order_detail_id' => $orderDetail->id,
                        'kode_tiket' => $kodeTiket,
                        'barcode_image' => 'barcodes/' . $barcodeFile,
                        'status_checkin' => 'belum',
                        'waktu_checkin' => null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.orders.show', $orderId)
            ->with('success', "Status order berhasil diubah dari {$oldStatus} menjadi {$request->status}");
    }

    /**
     * Export order ke PDF
     */
    public function export($orderId)
    {
        $order = Order::with([
            'orderDetails.tiket' => function($query) {
                $query->withTrashed()->with(['event' => function($q) {
                    $q->withTrashed();
                }]);
            },
            'user',
            'voucher',
            'attendees'
        ])->findOrFail($orderId);

        return view('222.admin.orders.export', compact('order'));
    }

    /**
     * Get order statistics
     */
    public function statistics()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'paid_orders' => Order::where('status', 'paid')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'total_revenue' => Order::where('status', 'paid')->sum('total_harga'),
        ];

        return response()->json($stats);
    }
}
