<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - MotoGP™</title>
</head>
<body>
    <h2>LAPORAN PENJUALAN MotoGP™</h2>
    <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    <hr>
    <h4>Ringkasan Penjualan per Event</h4>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Nama Event</th>
                <th>Tiket Terjual</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($eventReports as $report)
            <tr>
                <td>{{ $report->nama_event }}</td>
                <td>{{ number_format($report->total_tiket) }}</td>
                <td>Rp {{ number_format($report->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
            @php $grandTotal += $report->total_pendapatan; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2"><strong>TOTAL KESELURUHAN</strong></td>
                <td><strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
    <h4>Detail Transaksi</h4>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID Order</th>
                <th>User</th>
                <th>Total</th>
                <th>Voucher</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $order->user->name ?? 'User dihapus' }}</td>
                <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                <td>{{ $order->voucher->kode_voucher ?? '-' }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br><br>
    <div style="text-align: right;">
        <p>Penanggung Jawab,</p>
        <br><br><br>
    <p><strong>Admin MotoGP™</strong></p>
    </div>
</body>
</html>
