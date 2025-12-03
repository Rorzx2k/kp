@extends('layouts.dashboard')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-md">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Tambah Obat Baru</h2>

    <form action="{{ route('obat.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-medium">Nama Obat</label>
                <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Harga Jual</label>
                <input type="number" name="harga_jual" id="harga_jual" oninput="formatRupiah(this)" autocomplete="off" step="0.01" value="{{ old('harga_jual') }}" class="w-full border rounded-lg p-2 mt-1">
            </div>
        </div>

        <button type="submit" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Simpan
        </button>
    </form>
</div>

<script>

    function formatRupiah(input) {
    // Ambil angka mentah
    let value = input.value.replace(/\D/g, ""); 

    // Format menjadi rupiah (titik setiap ribuan)
    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    input.value = value;
}

</script>

@endsection