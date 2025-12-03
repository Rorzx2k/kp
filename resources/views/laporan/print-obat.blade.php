<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Obat Hampir Kadaluwarsa</title>
    <style>
        @page{
            margin: 0;
        }
        body { font-family: Arial, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 8px; text-align: center; }
        th { background: #f0f0f0; }
        h2, p { text-align: center; margin: 0; padding: 0; }
        .header { margin-bottom: 20px; }
        @media print {
            .no-print { display: none; }
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
        }
    </script>

</head>
<body>

<div class="header">
    <h2>Laporan Obat Hampir Kadaluwarsa</h2>
    <p>
        Periode:
        <strong>{{ $today->format('d-m-Y') }}</strong> s/d 
        <strong>{{ $sixMonthsLater->format('d-m-Y') }}</strong>
    </p>
    <p><small>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</small></p>

    <button class="no-print" onclick="window.print()">🖨 Cetak</button>
</div>

@if($stokHampirKadaluwarsa->isEmpty())
    <p style="text-align:center; margin-top:20px;">
        Tidak ada obat yang mendekati masa kadaluwarsa.
    </p>
@else
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kode Batch</th>
                <th>Satuan</th>
                <th>Jumlah</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Kadaluwarsa</th>
                <th>Sisa Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stokHampirKadaluwarsa as $i => $stok)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $stok->obat->nama_obat }}</td>
                    <td>{{ $stok->kode_batch }}</td>
                    <td>{{ ucfirst($stok->satuan) }}</td>
                    <td>{{ $stok->jumlah }}</td>
                    <td>{{ \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($stok->tanggal_kadaluwarsa)->format('d-m-Y') }}</td>
                    <td>
                        @php
                            $selisih = (int) \Carbon\Carbon::now()->diffInDays($stok->tanggal_kadaluwarsa, false);
                        @endphp

                        @if($selisih <= 0)
                            Sudah Kadaluwarsa
                        @else
                            {{ $selisih }} hari lagi
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

</body>
</html>