@if(!empty($cart))
<table class="w-full text-sm text-left border">
    <thead class="bg-gray-100">
        <tr>
            <th class="px-3 py-2">Nama Obat</th>
            <th class="px-3 py-2 text-center">Jumlah</th>
            <th class="px-3 py-2">Harga</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cart as $id => $item)
        <tr class="border-t">
            <td class="px-3 py-2">{{ $item['nama'] }}</td>
            <td class="px-3 py-2 text-center">
                <button onclick="kurangiItem({{ $id }})" 
                        class="bg-red-500 text-white px-2 rounded">−</button>
                <span class="mx-2">{{ $item['jumlah'] }}</span>
                <button onclick="tambahKeranjang({{ $id }})"
                        class="bg-green-500 text-white px-2 rounded">+</button>
            </td>
            <td class="px-3 py-2">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Belum ada item di keranjang.</p>
@endif