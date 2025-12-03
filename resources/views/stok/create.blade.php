@extends('layouts.dashboard')

@section('content')

    <div class="bg-white p-6 rounded-xl shadow-md">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">
        Tambah Batch Stok - {{ $obat->nama_obat }}
    </h2>

    <form action="{{ route('stok.store', $obat->id) }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-4">
        
            <div>
                <label class="block text-gray-700 font-medium">Kode Batch</label>
                <input type="string" name="kode_batch" required class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Jumlah</label>
                <input type="number" name="jumlah" required class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Satuan</label>
                <select name="satuan" required class="w-full border rounded-lg p-2 mt-1">
                    <option value="">-- Pilih Satuan --</option>
                    @foreach($satuans as $satuan)
                        <option value="{{ $satuan }}">{{ ucfirst($satuan) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" required class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluwarsa" required class="w-full border rounded-lg p-2 mt-1">
            </div>
        </div>

        <button type="submit" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Simpan
        </button>
    </form>
</div>

@endsection