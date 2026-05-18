<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        * { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; }

        body { margin: 0; padding: 20px; }

        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #1B3A2D; padding-bottom: 15px; }
        .header h1 { font-size: 20px; color: #1B3A2D; margin: 0 0 3px 0; }
        .header h2 { font-size: 14px; color: #2E7D4F; margin: 0 0 5px 0; font-weight: 600; }
        .header p { color: #666; margin: 2px 0; font-size: 9px; }

        .summary { display: table; width: 100%; margin-bottom: 20px; }
        .summary-card {
            display: table-cell;
            width: 25%;
            padding: 8px 10px;
            text-align: center;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
        }
        .summary-card .label { font-size: 8px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; }
        .summary-card .value { font-size: 16px; font-weight: 700; color: #1B3A2D; margin-top: 2px; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th {
            background: #1B3A2D;
            color: white;
            padding: 6px 8px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
        }
        table.data td {
            padding: 5px 8px;
            border-bottom: 1px solid #eee;
            font-size: 9px;
        }
        table.data tr:nth-child(even) { background: #fafafa; }
        table.data .text-right { text-align: right; }
        table.data .text-center { text-align: center; }
        table.data .fw-bold { font-weight: 700; }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 8px;
            color: #999;
            text-align: center;
        }

        .total-row { background: #f0f2f5 !important; font-weight: 700; }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <h1>🍽️ SIM Restoran</h1>
        <h2>Laporan Transaksi</h2>
        <p>
            Periode: {{ $startDate->format('d M Y') }}
            @if($startDate->format('Ymd') !== $endDate->format('Ymd'))
                — {{ $endDate->format('d M Y') }}
            @endif
        </p>
        <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
    </div>

    {{-- Summary --}}
    <div class="summary">
        <div class="summary-card">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Jumlah Transaksi</div>
            <div class="value">{{ $totalTx }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Rata-rata / Transaksi</div>
            <div class="value">Rp {{ number_format($totalTx > 0 ? $totalRevenue / $totalTx : 0, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Periode</div>
            <div class="value" style="font-size:11px">{{ $startDate->format('d/m') }} - {{ $endDate->format('d/m/Y') }}</div>
        </div>
    </div>

    {{-- Table --}}
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No Order</th>
                <th>Meja</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Items</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
                <th class="text-right">Dibayar</th>
                <th class="text-right">Kembalian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $p)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $p->paid_at->format('d/m/Y H:i') }}</td>
                    <td class="fw-bold">{{ $p->order->order_code }}</td>
                    <td class="text-center">{{ $p->order->table->table_number ?? '-' }}</td>
                    <td>{{ $p->order->customer_name ?: 'Walk-in' }}</td>
                    <td>{{ $p->user->name ?? '-' }}</td>
                    <td>{{ $p->order->items->map(fn($i) => $i->menu_name . ' x' . $i->quantity)->implode(', ') }}</td>
                    <td class="text-center">{{ strtoupper($p->payment_method) }}</td>
                    <td class="text-right fw-bold">Rp {{ number_format($p->total_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->paid_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->change_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="8" class="text-right">GRAND TOTAL</td>
                <td class="text-right" style="font-size:11px">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($payments->sum('paid_amount'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($payments->sum('change_amount'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        SIM Restoran — Laporan dibuat secara otomatis oleh sistem. Data valid pada saat dicetak.
    </div>
</body>
</html>
