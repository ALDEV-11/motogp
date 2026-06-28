<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Tiket;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * Tampilkan halaman checkout untuk event tertentu
     */
    public function checkout($eventId)
    {
        $event = Event::with(['venue', 'tikets'])->findOrFail($eventId);

        // Validasi: event sudah lewat (tanggal < hari ini)
        if (\Carbon\Carbon::parse($event->tanggal)->lt(now()->startOfDay())) {
            return redirect()->route('user.events.index')
                ->with('error', 'Maaf, event ini sudah berakhir dan tiket tidak tersedia lagi.');
        }

        return view('222.user.orders.checkout', compact('event'));
    }

    /**
     * Proses pemesanan tiket dengan database transaction
     */
    public function store(Request $request, $eventId)
    {
        $event = Event::with('tikets')->findOrFail($eventId);

        // Validasi: event sudah lewat (tanggal < hari ini)
        if (\Carbon\Carbon::parse($event->tanggal)->lt(now()->startOfDay())) {
            return redirect()->route('user.events.index')
                ->with('error', 'Gagal memproses pesanan: Event sudah berakhir.');
        }

        // Validasi input
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.tiket_id' => 'required|exists:tiket,id',
            'items.*.qty' => 'required|integer|min:1',
            'voucher_id' => 'nullable|exists:voucher,id',
        ], [
            'items.required' => 'Pilih minimal 1 tiket',
            'items.min' => 'Pilih minimal 1 tiket',
            'items.*.tiket_id.required' => 'Tiket tidak valid',
            'items.*.tiket_id.exists' => 'Tiket tidak ditemukan',
            'items.*.qty.required' => 'Jumlah tiket harus diisi',
            'items.*.qty.integer' => 'Jumlah tiket harus berupa angka',
            'items.*.qty.min' => 'Pilih minimal 1 tiket',
            'voucher_id.exists' => 'Voucher tidak valid',
        ]);

        $validated = $request->all();

        // Validasi items array tidak kosong dan ada item dengan qty > 0
        if (empty($validated['items'])) {
            return back()->with('error', 'Pilih minimal 1 tiket')
                ->withInput();
        }

        $hasValidItem = false;
        foreach ($validated['items'] as $item) {
            if (!empty($item['qty']) && $item['qty'] > 0) {
                $hasValidItem = true;
                break;
            }
        }

        if (!$hasValidItem) {
            return back()->with('error', 'Pilih minimal 1 tiket dengan jumlah > 0')
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $totalHarga = 0;
            $orderItems = [];
            $tiketUpdates = [];
            $voucher = null;

            // Validasi setiap tiket dan hitung total
            foreach ($validated['items'] as $item) {
                $tiket = Tiket::lockForUpdate()->findOrFail($item['tiket_id']);
                
                // Pastikan tiket milik event yang sama
                if ($tiket->event_id != $eventId) {
                    throw new \Exception('Tiket tidak sesuai dengan event yang dipilih');
                }

                // Validasi kuota
                if ($tiket->kuota < $item['qty']) {
                    throw new \Exception(
                        "Kuota tidak cukup untuk tiket {$tiket->jenis_tiket}. " .
                        "Sisa kuota: {$tiket->kuota}, diminta: {$item['qty']}"
                    );
                }

                $subtotal = $tiket->harga * $item['qty'];
                $totalHarga += $subtotal;

                $orderItems[] = [
                    'tiket_id' => $tiket->id,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal,
                    'tiket' => $tiket,
                ];

                $tiketUpdates[] = [
                    'id' => $tiket->id,
                    'kuota_baru' => $tiket->kuota - $item['qty'],
                ];
            }

            // Validasi dan proses voucher jika ada
            if (!empty($validated['voucher_id'])) {
                $voucher = Voucher::lockForUpdate()->findOrFail($validated['voucher_id']);

                // Validasi voucher
                if (!$voucher->is_aktif) {
                    throw new \Exception('Voucher tidak aktif');
                }

                if ($voucher->stok <= 0) {
                    throw new \Exception('Stok voucher habis');
                }

                // Terapkan diskon
                $totalHarga = $totalHarga - $voucher->potongan_harga;
                if ($totalHarga < 0) {
                    $totalHarga = 0;
                }
            }

            // Buat order
            $order = Order::create([
                'user_id' => session('user_id'),
                'voucher_id' => $voucher ? $voucher->id : null,
                'total_harga' => $totalHarga,
                'status' => 'pending',
            ]);

            // Buat order details
            foreach ($orderItems as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'tiket_id' => $item['tiket_id'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Update kuota tiket
            foreach ($tiketUpdates as $update) {
                Tiket::where('id', $update['id'])->update([
                    'kuota' => $update['kuota_baru'],
                ]);
            }

            // Kurangi stok voucher jika digunakan
            if ($voucher) {
                $voucher->decrement('stok');
            }

            DB::commit();

            return redirect()->route('user.orders.success', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Proses pembayaran order
     */
    public function pay(Request $request, $orderId)
    {
        $order = Order::with('orderDetails')->findOrFail($orderId);

        // Hanya user yang membuat order bisa membayar
        if ($order->user_id != session('user_id')) {
            abort(403, 'Unauthorized access');
        }

        // Order sudah dibayar
        if ($order->status === 'paid') {
            return redirect()->route('user.orders.show', $orderId)
                ->with('info', 'Pesanan sudah dibayar sebelumnya');
        }

        try {
            DB::beginTransaction();

            // Update status order menjadi paid
            $order->update([
                'status' => 'paid',
            ]);

            // Generate E-Ticket (Attendee) untuk setiap kuantitas tiket di dalam order
            foreach ($order->orderDetails as $detail) {
                // Buat e-tiket sebanyak 'qty' yang dibeli
                for ($i = 0; $i < $detail->qty; $i++) {
                    $kodeTiket = 'TIX-' . strtoupper(Str::random(8)) . '-' . $detail->id . '-' . ($i + 1);
                    
                    Attendee::create([
                        'order_detail_id' => $detail->id,
                        'kode_tiket' => $kodeTiket,
                        'barcode_image' => 'barcodes/' . $kodeTiket . '.png',
                        'status_checkin' => 'belum'
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('user.orders.show', $orderId)
                ->with('success', 'Pembayaran berhasil! E-Tiket Anda telah dikirim dan dapat dilihat di menu Tiket Saya.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan halaman sukses order
     */
    public function success($orderId)
    {
        $order = Order::with([
            'orderDetails.tiket' => function($query) {
                $query->withTrashed()->with(['event' => function($q) {
                    $q->withTrashed();
                }]);
            },
            'voucher',
            'user'
        ])->findOrFail($orderId);

        // Hanya user yang membuat order bisa melihat
        if ($order->user_id != session('user_id')) {
            abort(403, 'Unauthorized access');
        }

        return view('222.user.orders.success', compact('order'));
    }

    /**
     * Tampilkan daftar order user
     */
    public function index()
    {
        $orders = Order::where('user_id', session('user_id'))
            ->with(['orderDetails.tiket' => function($query) {
                $query->withTrashed()->with(['event' => function($q) {
                    $q->withTrashed();
                }]);
            }])
            ->latest()
            ->paginate(10);

        return view('222.user.orders.index', compact('orders'));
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
            'user'
        ])->findOrFail($orderId);

        // Hanya user yang membuat order bisa melihat
        if ($order->user_id != session('user_id')) {
            abort(403, 'Unauthorized access');
        }

        return view('222.user.orders.show', compact('order'));
    }

    /**
     * Tampilkan daftar tiket user
     */
    public function tickets()
    {
        $tickets = Attendee::whereHas('orderDetail.order', function ($query) {
                $query->where('user_id', session('user_id'));
            })
            ->with([
                'orderDetail.tiket' => function($query) {
                    $query->withTrashed()->with(['event' => function($q) {
                        $q->withTrashed();
                    }]);
                },
                'orderDetail.order',
            ])
            ->latest()
            ->paginate(12);

        return view('222.user.tickets.index', compact('tickets'));
    }

    /**
     * Hapus order dan kembalikan kuota jika pending
     */
    public function destroy($orderId)
    {
        $order = Order::with('orderDetails.tiket')->findOrFail($orderId);

        if ($order->user_id != session('user_id')) {
            abort(403, 'Unauthorized access');
        }

        try {
            DB::beginTransaction();

            if ($order->status == 'pending') {
                // Return kuota tiket
                foreach ($order->orderDetails as $detail) {
                    $tiket = $detail->tiket;
                    if ($tiket) {
                        $tiket->kuota += $detail->qty;
                        $tiket->save();
                    }
                }
                
                // Return stok voucher jika ada
                if ($order->voucher_id) {
                    $voucher = Voucher::find($order->voucher_id);
                    if ($voucher) {
                        $voucher->increment('stok');
                    }
                }
            }

            // Hapus order detail (kasih trigger on delete cascade di DB atau manual)
            $order->orderDetails()->delete();
            
            // Hapus order
            $order->delete();

            DB::commit();

            return redirect()->route('user.orders.index')->with('success', 'Pesanan berhasil dihapus dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus pesanan: ' . $e->getMessage());
        }
    }
}
