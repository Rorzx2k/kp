@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
    <h2 class="text-center mb-4">Laporan Obat Hampir Kadaluwarsa</h2>

    <div class="flex flex-wrap gap-3 mb-4">
    <a href="{{ route('laporan.obat.print') }}" target="_blank" 
       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Cetak Laporan</a>
    </div>
    <p class="text-center">
        Menampilkan obat yang akan kadaluwarsa dalam waktu 
        <strong>6 bulan</strong> ke depan ({{ $today->format('d-m-Y') }} s/d {{ $sixMonthsLater->format('d-m-Y') }})
    </p>
    

    @if($stokHampirKadaluwarsa->isEmpty())
        <div class="alert alert-success text-center">
            🎉 Semua obat masih aman, belum ada yang mendekati tanggal kadaluwarsa.
        </div>
    @else
        <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-2 text-center">No</th>
                    <th class="p-2 text-center">Nama Obat</th>
                    <th class="p-2 text-center">Kode Batch</th>
                    <th class="p-2 text-center">Satuan</th>
                    <th class="p-2 text-center">Jumlah</th>
                    <th class="p-2 text-center">Tanggal Masuk</th>
                    <th class="p-2 text-center">Tanggal Kadaluwarsa</th>
                    <th class="p-2 text-center">Sisa Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stokHampirKadaluwarsa as $index => $stok)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2 text-center">{{ $index + 1 }}</td>
                        <td class="p-2 text-center">{{ $stok->obat->nama_obat }}</td>
                        <td class="p-2 text-center">{{ $stok->kode_batch }}</td>
                        <td class="p-2 text-center">{{ ucfirst($stok->satuan) }}</td>
                        <td class="p-2 text-center">{{ $stok->jumlah }}</td>
                        <td class="p-2 text-center">{{ \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d-m-Y') }}</td>
                        <td class="p-2 text-center">{{ \Carbon\Carbon::parse($stok->tanggal_kadaluwarsa)->format('d-m-Y') }}</td>
                        <td class="p-2 text-center">
                            @php
                                $selisih = (int) \Carbon\Carbon::now()->diffInDays($stok->tanggal_kadaluwarsa, false);
                            @endphp
                            @if($selisih <= 0)
                                <span class="badge bg-danger">Sudah Kadaluwarsa</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $selisih }} hari lagi</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection