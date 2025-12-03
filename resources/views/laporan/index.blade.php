@extends('layouts.dashboard')

@section('content')

    <div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Laporan Transaksi</h1>

    <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap gap-3 mb-4">
    <a href="{{ route('laporan.print', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}"
    target="_blank"
    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
    Cetak
    </a>

        <div>
            <label class="block text-sm font-medium">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="border rounded px-2 py-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="border rounded px-2 py-1">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
            {{-- <a href="{{ route('laporan.print', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}"
                target="_blank"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Cetak
            </a> --}}
        </div>
    </form>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-2 text-left">Tanggal</th>
                    <th class="p-2 text-left">Kode Transaksi</th>
                    <th class="p-2 text-left">Kasir</th>
                    <th class="p-2 text-left">Obat</th>
                    <th class="p-2 text-right">Total</th>
                    <th class="p-2 text-left">Metode</th>
                </tr>
            </thead>
            <tbody> 
                @forelse ($transaksis as $trx)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y') }}</td>
                        <td class="p-2">{{ $trx->kode_transaksi }}</td>
                        <td class="p-2">{{ $trx->user->name }}</td>
                        <td class="p-2">@foreach($trx->transaksiDetails as $detail)
                            {{ $detail->obat->nama_obat}} ({{$detail->jumlah}} x {{number_format($detail->obat->harga_jual, 0, ',', '.')}}) <br>
                            @endforeach
                        </td>
                        {{-- <td class="p-2">{{$trx->stok->satuan}}</td> --}}
                        <td class="p-2 text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td class="p-2">{{ strtoupper($trx->metode_pembayaran) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500">Tidak ada transaksi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection