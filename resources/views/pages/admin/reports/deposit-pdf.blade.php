<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengambilan Sampah</title>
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

        /* ✅ Signature dua kolom */
        .signature-section {
            clear: both;
            margin-top: 80px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            width: 45%;
            text-align: center;
        }

        .signature-box p {
            margin: 5px 0;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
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
    <p><strong>Jumlah Pengambilan:</strong> {{ count($deposits) }} data</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nasabah</th>
                <th>Jenis Sampah</th>
                <th>Berat (KG)</th>
                <th>Harga/KG</th>
                <th>Total</th>
                <th>Penerima</th>
            </tr>
        </thead>
        <tbody>
    @forelse($deposits as $i => $d)
        <tr>
            <td style="text-align:center;">{{ $i + 1 }}</td>
            <td style="text-align:center;">{{ $d->deposit_date->format('d/m/Y') }}</td>
            <td>{{ $d->user->name }}</td>
            <td>{{ $d->wasteType->name }}</td>
            <td class="text-right">{{ number_format($d->weight_kg, 2) }}</td>
            <td class="text-right">Rp {{ number_format($d->price_per_kg, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($d->total_amount, 0, ',', '.') }}</td>
            <td>{{ $d->receiver->name }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="8" style="text-align:center; padding:15px; color:#666;">
                Tidak Ada Data
            </td>
        </tr>
    @endforelse
</tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <th>Total Berat:</th>
                <td class="text-right">{{ number_format($totalWeight, 2) }} KG</td>
            </tr>
            <tr>
                <th>Total Nilai:</th>
                <td class="text-right">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>


{{-- ✅ Dua kolom tanda tangan rapi dan diberi jarak lebih jauh dari tabel --}}
<table style="width:100%; margin-top:130px; border:none; border-collapse:collapse; font-size:13px;">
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
