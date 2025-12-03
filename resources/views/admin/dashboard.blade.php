@extends('layouts.dashboard')

@section('content')

    <header class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ $title ?? 'Beranda' }}</h1>
                <p class="text-gray-500">Selamat datang, {{ auth()->user()->name }}!</p>
            </header>
<div class="grid grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold text-gray-700 mb-2">Total Data Obat</h2>
        <p class="text-3xl font-bold text-blue-600">{{$totalObat ?? 0}}</p>
    </div>


    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold text-gray-700 mb-2">Stok Hampir Kadaluwarsa</h2>
        <p class="text-3xl font-bold text-yellow-500">{{$stokHampirKadaluwarsa ?? 0}}</p>
    </div>

    {{-- <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold text-gray-700 mb-2">Transaksi Hari Ini</h2>
        <p class="text-3xl font-bold text-green-600">42</p>
    </div> --}}
</div>

{{-- <div class="mt-8 bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-semibold mb-4">Riwayat Transaksi Terbaru</h2>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b">
                <th class="py-2 px-4">No</th>
                <th class="py-2 px-4">Nama Obat</th>
                <th class="py-2 px-4">Jumlah</th>
                <th class="py-2 px-4">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2 px-4">1</td>
                <td class="py-2 px-4">Paracetamol</td>
                <td class="py-2 px-4">20</td>
                <td class="py-2 px-4">07 Nov 2025</td>
            </tr>
        </tbody>
    </table>
</div> --}}

@endsection