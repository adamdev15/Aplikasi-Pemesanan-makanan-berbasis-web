<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - {{ \App\Models\Setting::first()->nama_toko ?? 'GHEZKA KUE' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }
        .summary div {
            text-align: center;
            flex: 1;
        }
        .summary div h3 {
            margin: 0 0 5px 0;
            font-size: 14px;
            color: #666;
        }
        .summary div p {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .status {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
            font-size: 14px;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #e65c00; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Cetak Laporan / Simpan PDF</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #666; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header">
        <h1>Laporan Penjualan {{ \App\Models\Setting::first()->nama_toko ?? 'GHEZKA KUE' }}</h1>
        <p>
            Periode: 
            @if(request('start_date') && request('end_date'))
                {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}
            @else
                Keseluruhan
            @endif
        </p>
    </div>

    <div class="summary">
        <div>
            <h3>Total Transaksi</h3>
            <p>{{ $totalTransaksi }}</p>
        </div>
        <div>
            <h3>Produk Terjual</h3>
            <p>{{ $produkTerjual }}</p>
        </div>
        <div>
            <h3>Total Pendapatan</h3>
            <p>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Pembayaran</th>
                <th class="text-right">Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td><strong>{{ $order->id_pesanan }}</strong></td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->user->nama ?? '-' }}</td>
                    <td>{{ strtoupper($order->metode_pembayaran) }}</td>
                    <td class="text-right">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="status">{{ $order->status_pesanan }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }}</p>
        <br><br><br>
        <p><strong>Admin</strong></p>
    </div>
</body>
</html>
