@extends('layouts.dashboard')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-md">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Edit Pegawai</h2>

    <form action="{{ route('users.update',$user->id )}}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Email</label>
                <input type="string" name="email" step="0.01" value="{{ old('email') }}" class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Password</label>
                <input type="password" name="password" step="0.01" value="{{ old('password') }}" class="w-full border rounded-lg p-2 mt-1">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Role</label>
                <select name="role" required class="w-full border rounded-lg p-2 mt-1">
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Simpan
        </button>
    </form>
</div>

@endsection