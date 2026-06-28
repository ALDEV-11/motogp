<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Tiket PDF</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .ticket-container { border: 2px dashed #333; padding: 24px; max-width: 480px; margin: 0 auto; }
        .barcode { margin: 24px 0; text-align: center; }
        .info { margin-bottom: 12px; }
        .label { color: #888; font-size: 0.95em; }
        .value { font-weight: bold; font-size: 1.1em; }
    </style>
</head>
<body>
    <div class="ticket-container">
        <h2 style="text-align:center; margin-bottom:24px;">Tiket Masuk Event</h2>
        <div class="info"><span class="label">Kode Tiket:</span> <span class="value">{{ $ticket->kode_tiket }}</span></div>
        <div class="info"><span class="label">Event:</span> <span class="value">{{ $ticket->orderDetail->tiket->event->nama_event ?? '-' }}</span></div>
        <div class="info"><span class="label">Jenis Tiket:</span> <span class="value">{{ $ticket->orderDetail->tiket->jenis_tiket ?? '-' }}</span></div>
        <div class="info"><span class="label">Order ID:</span> <span class="value">#{{ str_pad($ticket->orderDetail->order->id ?? 0, 6, '0', STR_PAD_LEFT) }}</span></div>
        <div class="info"><span class="label">Status Check-in:</span> <span class="value">{{ $ticket->status_checkin === 'sudah' ? 'Sudah Check-in' : 'Belum Check-in' }}</span></div>
        <div class="info"><span class="label">Waktu Check-in:</span> <span class="value">{{ $ticket->waktu_checkin ? $ticket->waktu_checkin->format('d M Y H:i') : '-' }}</span></div>
        <div class="barcode">
            @php
                $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
                $barcodeBase64 = base64_encode($generator->getBarcode($ticket->kode_tiket, $generator::TYPE_CODE_128));
            @endphp
            <img src="data:image/png;base64,{{ $barcodeBase64 }}" alt="Barcode Tiket" style="height:60px; width:100%; object-fit:contain; background:#fff; border:1px dashed #ccc; padding:4px;" />
        </div>
        <div style="text-align:center; font-size:0.95em; color:#888; margin-top:18px;">Tunjukkan tiket ini saat check-in event.</div>
    </div>
</body>
</html>
