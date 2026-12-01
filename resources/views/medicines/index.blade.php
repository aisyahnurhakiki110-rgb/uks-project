@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Header / Judul -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-purple-400">💊 Manajemen Stok Obat UKS</h1>
            <a href="#" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition">
                + Tambah Obat Baru
            </a>
        </div>

        <!-- Tabel Data Obat -->
        <div class="bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-700">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-gray-300 uppercase text-sm">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Obat</th>
                        <th class="py-3 px-4">Stok</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <tr class="hover:bg-gray-750 transition">
                        <td class="py-3 px-4">1</td>
                        <td class="py-3 px-4 font-semibold text-white">Paracetamol</td>
                        <td class="py-3 px-4">
                            <span class="bg-green-900 text-green-300 px-2 py-1 rounded text-xs">50 strip</span>
                        </td>
                        <td class="py-3 px-4 text-gray-400">Obat penurun panas dan pereda nyeri</td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <button class="text-blue-400 hover:underline">Edit</button>
                            <button class="text-red-400 hover:underline">Hapus</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-750 transition">
                        <td class="py-3 px-4">2</td>
                        <td class="py-3 px-4 font-semibold text-white">Antangin / Tolak Angin</td>
                        <td class="py-3 px-4">
                            <span class="bg-green-900 text-green-300 px-2 py-1 rounded text-xs">20 sachet</span>
                        </td>
                        <td class="py-3 px-4 text-gray-400">Pereda masuk angin</td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <button class="text-blue-400 hover:underline">Edit</button>
                            <button class="text-red-400 hover:underline">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection