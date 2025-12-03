@extends('layouts.dashboard')


@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Transaksi Obat</h1>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Bagian Kiri: Daftar Obat --}}
        <div class="lg:col-span-2">
            <form method="GET" action="{{ route('transaksi.index') }}" class="mb-4">
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari obat..." class="border rounded px-3 py-2 w-full">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cari</button>
                </div>
            </form>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($obats as $obat)
                <div class="bg-white rounded-xl shadow p-3 flex flex-col justify-between">
                    <div>
                        {{-- <div class="h-28 bg-gray-100 rounded-lg flex items-center justify-center mb-2">
                            <span class="text-gray-400 text-sm">No Image</span>
                        </div> --}}
                        <h2 class="text-base font-semibold">{{ $obat->nama_obat }}</h2>
                        <p class="text-gray-600 text-sm">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</p>
                        <p class="text-gray-600 text-sm"> {{ $obat->stoks->sum('jumlah')}}</p>
                    </div>
                    @if($obat->stoks->sum('jumlah')>0)
                    <form action="{{ route('transaksi.add', $obat->id) }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit"
                            class="w-full bg-green-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-green-700">
                            + Tambah
                        </button>
                    </form>
                    @else
                    <button disabled class="w-full bg-gray-400 text-white px-3 py-2 rounded-lg text-sm cursor-not-allowed mt-3">
                        Stok Habis
                    </button>
                    @endif
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $obats->links() }}
            </div>
        </div>

        {{-- Bagian Kanan: Keranjang --}}
        <div class="bg-white shadow rounded-xl p-4">
            <h2 class="text-lg font-semibold mb-3">Keranjang</h2>

            @if(empty($cart))
                <p class="text-gray-500">Belum ada obat ditambahkan.</p>
            @else
                <table class="w-full text-sm mb-4">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left p-1">Obat</th>
                            <th class="text-center p-1">Qty</th>
                            <th class="text-center p-1">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $item)
                            @php $subtotal = $item['harga_jual'] * $item['jumlah']; $total += $subtotal; @endphp
                            <tr class="border-b">
                                <td class="p-1">{{ $item['nama_obat'] }}</td>
                                <td class="p-1 text-center">
                                    <form action="{{ route('transaksi.update', $id) }}" method="POST">
                                        @csrf
                                        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}"
                                            class="w-12 border rounded text-center text-sm">
                                        <button class="text-blue-600 text-xs ml-1">OK</button>
                                    </form>
                                </td>
                                <td class="p-1 text-center">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                <td class="p-1 text-center">
                                    <form action="{{ route('transaksi.remove', $id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 text-xs">x</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="border-t pt-2">
                    <p class="font-semibold mb-2">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
                    <form action="{{ route('transaksi.store') }}" method="POST" class="flex flex-col gap-2">
                        @csrf
                        <select name="metode_pembayaran" required class="border rounded px-2 py-1 text-sm">
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="cash">Cash</option>
                            <option value="qris">QRIS</option>
                        </select>
                        <button type="submit"
                            class="bg-green-600 text-white py-2 rounded hover:bg-green-700 text-sm">
                            Bayar Sekarang
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection