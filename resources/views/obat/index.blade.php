@extends('layouts.dashboard')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar Obat</h2>
        <a href="{{ route('obat.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Tambah Obat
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
                <th class="border px-3 py-2">Nama Obat</th>
                <th class="border px-3 py-2">Harga Jual</th>
                <th class="border px-3 py-2">Total Stok</th>
                <th class="border px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $obat)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $obat->nama_obat }}</td>
                <td class="border px-3 py-2">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                <td class="border px-3 py-2 text-center">
                    {{ $obat->stoks->sum('jumlah') ?? 0 }}
                </td>
                <td class="border px-3 py-2 text-center space-x-1">
                    <a href="{{ route('stok.index', $obat->id) }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs">
                        + Stok
                    </a>
                    <a href="{{ route('obat.edit', $obat->id) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                        Sunting
                    </a>
                    {{-- <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                            Hapus
                        </button>
                    </form> --}}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-3 text-gray-500">Belum ada data obat</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection