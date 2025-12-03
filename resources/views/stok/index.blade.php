@extends('layouts.dashboard')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">
            Stok Obat: {{ $obat->nama_obat }}
        </h2>
        <a href="{{ route('stok.create', $obat->id) }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Tambah Batch
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2">Kode Batch</th>
                <th class="border px-3 py-2">Satuan</th>
                <th class="border px-3 py-2">Jumlah</th>
                <th class="border px-3 py-2">Tanggal Masuk</th>
                <th class="border px-3 py-2">Tanggal Kadalwuarsa</th>
                <th class="border px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obat->stoks as $stok)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $stok->kode_batch }}</td>
                <td class="border px-3 py-2">{{ ucfirst($stok->satuan) }}</td>
                <td class="border px-3 py-2">{{ $stok->jumlah }}</td>
                <td class="border px-3 py-2">{{ $stok->tanggal_masuk }}</td>
                <td class="border px-3 py-2">{{ $stok->tanggal_kadaluwarsa }}</td>
                <td class="border px-3 py-2 text-center">
                    <form action="{{ route('stok.destroy', $stok->id) }}" method="POST" onsubmit="return confirm('Hapus batch ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-3 text-gray-500">Belum ada batch stok</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection