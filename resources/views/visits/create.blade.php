@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-md">
    <h2 class="text-2xl font-bold text-purple-400 mb-6">Form Kunjungan UKS</h2>

  <form action="{{ route('students.store') }}" method="POST">
    @csrf
    
    <!-- Input NIS -->
    <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control" required>
    </div>

    <!-- Input Nama -->
    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <!-- Input Kelas -->
    <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Siswa</button>
</form>

    <!-- Input Keluhan -->
    <div class="mb-4">
        <label for="keluhan" class="block text-gray-300 text-sm font-medium mb-2">Keluhan / Sakit</label>
        <textarea name="keluhan" id="keluhan" rows="3" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2.5 text-white" required></textarea>
    </div>

    <!-- Input Penanganan / Tindakan -->
    <div class="mb-4">
        <label for="penanganan" class="block text-gray-300 text-sm font-medium mb-2">Penanganan / Tindakan</label>
        <input type="text" name="penanganan" id="penanganan" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2.5 text-white" required>
    </div>

    <!-- Tombol Simpan -->
    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-2.5 rounded-lg">
        Simpan Kunjungan
    </button>
</form>
</div>
