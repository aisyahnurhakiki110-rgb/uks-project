<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catat Kunjungan Baru - UKS Sekolah</title>
    <style>
        body { font-family: Arial, sans-serif; background: #1a1a1a; color: #fff; padding: 20px; }
        form { max-width: 500px; margin-top: 20px; background: #242424; padding: 20px; border-radius: 8px; border: 1px solid #444; }
        .mb-3 { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #ddd; }
        input, select, textarea { width: 100%; padding: 10px; background: #333; border: 1px solid #555; color: #fff; border-radius: 4px; box-sizing: border-box; }
        textarea { resize: vertical; height: 80px; }
        button { background: #7c3aed; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        button:hover { background: #6d28d9; }
        a { color: #a78bfa; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h2>Catat Kunjungan & Sakit Baru</h2>
    
    <form action="{{ route('visits.store') }}" method="POST">
        @csrf
        
        <!-- Nama Siswa (Bisa diketik atau dipilih dari daftar database) -->
        <div class="mb-3">
            <label for="student_search">Nama Siswa</label>
            <input list="list-siswa" name="student_name" id="student_search" class="form-control" placeholder="Ketik atau pilih nama siswa..." required>
            <datalist id="list-siswa">
                @foreach($students as $student)
                    <option value="{{ $student->nama }} (Kelas: {{ $student->kelas }})">
                @endforeach
            </datalist>
        </div>

        <!-- Tanggal & Waktu Kunjungan -->
        <div class="mb-3">
            <label for="tanggal_kunjungan">Tanggal & Waktu</label>
            <input type="datetime-local" name="tanggal_kunjungan" id="tanggal_kunjungan" required>
        </div>

        <!-- Keluhan Siswa -->
        <div class="mb-3">
            <label for="keluhan">Keluhan</label>
            <textarea name="keluhan" id="keluhan" placeholder="Tuliskan keluhan siswa..." required></textarea>
        </div>

        <!-- Tindakan / Penanganan -->
        <div class="mb-3">
            <label for="penanganan">Tindakan / Penanganan</label>
            <textarea name="penanganan" id="penanganan" placeholder="Tindakan yang diberikan..." required></textarea>
        </div>

        <!-- Pilih Obat (Opsional) -->
        <div class="mb-3">
            <label for="medicine_id">Obat Diberikan (Opsional)</label>
            <select name="medicine_id" id="medicine_id">
                <option value="">-- Tanpa Obat --</option>
                @foreach($medicines as $medicine)
                    <option value="{{ $medicine->id }}">{{ $medicine->name }} (Stok: {{ $medicine->stock }})</option>
                @endforeach
            </select>
        </div>

        <!-- Jumlah Obat -->
        <div class="mb-3">
            <label for="jumlah_obat">Jumlah Obat Diberikan</label>
            <input type="number" name="jumlah_obat" id="jumlah_obat" value="0" min="0">
        </div>

        <!-- Status / Keterangan Akhir -->
        <div class="mb-3">
            <label for="status">Status</label>
            <select name="status" id="status" required>
                <option value="Istirahat di UKS">Istirahat di UKS</option>
                <option value="Pulang ke Rumah">Pulang ke Rumah</option>
                <option value="Dirujuk ke Puskesmas/RS">Dirujuk ke Puskesmas/RS</option>
            </select>
        </div>

        <button type="submit">Simpan Catatan Kunjungan</button>
    </form>

    <p style="margin-top: 20px;"><a href="{{ route('visits.index') }}">&larr; Kembali ke Daftar Kunjungan</a></p>
</body>
</html>