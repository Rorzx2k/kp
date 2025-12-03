<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>
    <style>
        @page{
            margin: 0;
        }
        body { font-family: monospace; width: 240px; }
        h3 { text-align: center; margin-bottom: 5px; }
        table { width: 100%; font-size: 13px; }
        td { padding: 2px 0; }
        .total { font-weight: bold; border-top: 1px dashed #000; margin-top: 5px; padding-top: 5px; }
    </style>
    <script>
        window.onload = function () {
            window.print();
        }
    </script>
</head>
<body>

<h3>APOTEK TEMA</h3>
<p style="text-align:center; font-size:12px;">Jl. Contoh No.1</p>
<hr>

<p>Kode: {{ $trx->kode_transaksi }}</p>
<p>Tanggal: {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y H:i') }}</p>
<p>Kasir: {{ $trx->user->name }}</p>
<hr>

<table>
    @foreach($trx->transaksiDetails as $item)
        <tr>
            <td>{{ $item->obat->nama_obat}}</td>
            <td>{{ $item->jumlah}} x {{ number_format($item->obat->harga_jual, 0, ',','.')}}</td>
            <td>{{ $item->obat->harga_jual ?? 0}}</td>
            <td style="text-align:right;">Rp {{ $trx->total_harga ?? 0}}</td>
        </tr>
    @endforeach
</table>

<p class="total">
    Total : Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
</p>

<p>Metode: {{ strtoupper($trx->metode_pembayaran) }}</p>

<hr>
<p style="text-align:center;">Terima Kasih<br>Semoga Lekas Sembuh</p>

</body>
</html>
