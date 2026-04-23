@extends('layout')

@section('title', 'Pegawai')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold">Daftar Pegawai</h1>
        <a href="/pegawai/create" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Tambah Pegawai</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">No</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Nama</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">NIP</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Email</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Bidang</th>
                    <th class="px-4 py-2 text-center text-sm font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse ($pegawai as $item)
                <tr class="border-b">
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item['nama'] }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item['nip'] }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item['email'] }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item['bidang'] }}</td>
                    <td class="px-4 py-3 text-center flex justify-center gap-2">
                        {{-- Class diganti agar berbentuk tombol kotak --}}
                        <a href="/pegawai/{{ $item['id'] }}/edit" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">Edit</a>

                        <form action="/pegawai/{{ $item['id'] }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data pegawai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection