@extends('layouts.dashboard')

@section('content')

<header class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ $title ?? 'Beranda' }}</h1>
                <p class="text-gray-500">Selamat datang, {{ auth()->user()->name }}!</p>
            </header>


<div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Menu Kasir</h2>
    <p>Selamat datang di beranda Kasir. Anda dapat mengelola transaksi harian di sini.</p>

</div>

@endsection