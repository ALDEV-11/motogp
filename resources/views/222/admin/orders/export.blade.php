<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
</head>
<body>
    <h2>INVOICE ORDER #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h2>
    <p>Tanggal: {{ $order->created_at->format('d M Y H:i') }}</p>
    <hr>
    <h4>Data Pembeli</h4>
    <p>Nama: {{ $order->user->name }}</p>
    <p>Email: {{ $order->user->email }}</p>
    <hr>
    <h4>Informasi Order</h4>
    <p>Nomor Order: #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
    <p>Status: {{ ucfirst($order->status) }}</p>
    <p>Total Item: {{ $order->orderDetails->sum('qty') }} Tiket</p>
    <hr>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Event</th>
                <th>Jenis Tiket</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderDetails as $detail)
                <tr>
                    <td>{{ $detail->tiket->event->nama_event }}<br>{{ \Carbon\Carbon::parse($detail->tiket->event->tanggal)->format('d M Y') }}</td>
                    <td>{{ $detail->tiket->jenis_tiket }}</td>
                    <td>{{ $detail->qty }}</td>
                    <td>Rp {{ number_format($detail->tiket->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if ($order->voucher)
        <p>Voucher: {{ $order->voucher->kode_voucher }}<br>Diskon: Rp {{ number_format($order->voucher->potongan_harga, 0, ',', '.') }}</p>
    @endif
    <p><strong>Total Pembayaran: Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></p>
    <hr>
    <p>Terima kasih telah memesan tiket di MotoGP™.</p>
    <p>{{ date('d M Y H:i') }}</p>
</body>
</html>
