<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian</title>
    <style>
        body {
            font-family: monospace;
            width: 260px; /* cocok untuk printer thermal 58mm */
            margin: auto;
            font-size: 13px;
        }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; }
        td { padding: 2px 0; }
    </style>
</head>

<body onload="window.print(); setTimeout(() => window.close(), 600);">

<div class="center">
    <strong>MY DARLING BANK SAMPAH</strong><br>
    <small>Kelurahan Kadu Agung, Kec. Tigaraksa</small><br>
    <small>Kab. Tangerang< - Banten </small><br>
    <small>{{ $withdrawal->withdrawal_date->format('d-m-Y') }}</small>
</div>

    <div class="line"></div>
    <!-- <small>Struk Pembelian</small><br> -->
    <p>Nasabah : <strong>{{ $withdrawal->user->name }}</strong></p>
    <p>Petugas : {{ $withdrawal->processor->name }}</p>

    <div class="line"></div>

    <table>
        @foreach ($withdrawal->items as $item)
        <tr>
            <td>{{ $item->item_name }} ({{ $item->quantity }})</td>
            <td style="text-align:right">
                Rp {{ number_format($item->total_amount, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <p>Total Belanja :
        <strong>Rp {{ number_format($withdrawal->total_amount, 0, ',', '.') }}</strong>
    </p>

    <p>Dari Saldo :
        Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}
    </p>

    <p>Pembayaran Tunai :
        Rp {{ number_format($withdrawal->cash_amount, 0, ',', '.') }}
    </p>

    <div class="line"></div>

    <p class="center">Terima kasih</p>

</body>
</html>
