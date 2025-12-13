<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penarikan Saldo</title>
    <style>
        body {
            font-family: "Arial", sans-serif;
            margin: 0;
            padding: 25px 40px;
            color: #333;
            font-size: 13px;
        }

        h1 {
            text-align: center;
            margin-bottom: 8px;
            font-size: 20px;
            font-weight: bold;
        }

        .report-header {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        thead {
            background-color: #f3f4f6;
        }

        th, td {
            border: 1px solid #999;
            padding: 7px 8px;
        }

        th {
            text-align: center;
        }

        .text-right { text-align: right; }

        .summary {
            margin-top: 25px;
            width: 50%;
            float: right;
        }

        .summary table {
            border: none;
        }

        .summary th, .summary td {
            border: none;
            padding: 5px 0;
            font-size: 13px;
        }

        @media print {
            button { display: none; }
            body { margin: 15mm; }
        }
    </style>
</head>
<body>

    <div class="report-header">
            <h1>Laporan Pengambilan Sampah</h1>
            <p>Periode: {{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</p>
            {{-- ✅ Keterangan RT & RW jika difilter --}}
    @if(request('rt') || request('rw'))
        <p>
            <strong>Wilayah:</strong>
            @if(request('rt'))
                RT {{ request('rt') }}
            @endif

            @if(request('rw'))
                {{ request('rt') ? '/' : '' }} RW {{ request('rw') }}
            @endif
        </p>
    @endif
    </div>

    <p><strong>Tanggal Cetak:</strong> {{ date('d/m/Y') }}</p>
    <p><strong>Jumlah Penarikan:</strong> {{ count($withdrawals) }} data</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nasabah</th>
                <th>Total Belanja</th>
                <th>Dari Saldo</th>
                <th>Tunai</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($withdrawals as $index => $w)
                <tr>
                    <td style="text-align:center;">{{ $index + 1 }}</td>
                    <td style="text-align:center;">{{ $w->withdrawal_date->format('d/m/Y') }}</td>
                    <td>{{ $w->user->name }}</td>
                    <td class="text-right">Rp {{ number_format($w->total_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($w->amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($w->cash_amount, 0, ',', '.') }}</td>
                    <td>{{ $w->processor->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:15px; color:#666;">
                        Tidak Ada Data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <th>Total Penarikan dari Saldo:</th>
                <td class="text-right">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total Pembayaran Tunai:</th>
                <td class="text-right">Rp {{ number_format($totalCashAmount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total Keseluruhan:</th>
                <td class="text-right">Rp {{ number_format($totalAmount + $totalCashAmount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- ✅ Dua kolom tanda tangan tanpa border dan jarak lega --}}
    <table style="width:100%; margin-top:100px; border:none; border-collapse:collapse; font-size:13px;">
        <tr>
            <td style="width:50%; text-align:center; vertical-align:top; border:none;">
                <p>Mengetahui,</p>
                <p><strong>Ketua Bank Sampah</strong></p>
                <br><br><br>
                <p>(........................................)</p>
            </td>

            <td style="width:50%; text-align:center; vertical-align:top; border:none;">
                <p>{{ date('d F Y') }}</p>
                <p><strong>Petugas</strong></p>
                <br><br><br>
                <p>({{ auth()->user()->name }})</p>
            </td>
        </tr>
    </table>

</body>
</html>
