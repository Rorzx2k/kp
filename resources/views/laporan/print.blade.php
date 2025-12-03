<!DOCTYPE html>
<html>
<head>
    <style>
        @page {
            margin: 0;
        }
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #888; padding: 8px; font-size: 13px; }
        th { background: #f2f2f2; }
        h2 { text-align: center; }
        .info { font-size: 14px; }
    </style>

    <script>
        window.onload = function () {
            window.print();
        }
    </script>
</head>
<body>

<H2>Apotek TeMa</H2>
<h2>LAPORAN TRANSAKSI</h2>

<p class="info">
    Periode:
    {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') : '-' }}
    &nbsp; s/d &nbsp;
    {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') : '-' }}
</p>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Kode Transaksi</th>
            <th>Nama Obat</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Metode</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transaksis as $trx)
            @foreach ($trx->transaksiDetails as $detail)
            <tr>
                <td>{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y') }}</td>
                <td>{{ $trx->kode_transaksi }}</td>
                <td>{{ $detail->obat->nama_obat ?? '-' }}</td>
                {{-- <td>{{ $trx->stok->satuan }}</td> --}}
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                <td>{{ strtoupper($trx->metode_pembayaran) }}</td>
            </tr>
            @endforeach
        @endforeach
    </tbody>
</table>

</body>
</html>
