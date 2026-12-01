<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Kesehatan & Kalkulator IMT - UKS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
        }
        .card-custom {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 12px;
            max-width: 650px;
            margin: 0 auto;
        }
        .text-purple {
            color: #a78bfa;
        }
        .btn-purple {
            background-color: #7c3aed;
            color: white;
            border: none;
            font-weight: bold;
        }
        .btn-purple:hover {
            background-color: #6d28d9;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="mb-4 text-center">
        <h2 class="fw-bold text-white mb-2">📊 Kalkulator IMT & Cek Kesehatan Siswa</h2>
        <p class="text-secondary">Pemeriksaan terpadu Indeks Massa Tubuh (IMT), Tekanan Darah (Tensi), dan Kadar Hemoglobin (Hb).</p>
    </div>

    <div class="card card-custom p-4 shadow">
        <h4 class="mb-4 text-purple">Form Pemeriksaan Kesehatan</h4>

        <!-- 1. IMT: Berat & Tinggi -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="berat" class="form-label text-light">Berat Badan (kg):</label>
                <input type="number" id="berat" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 50" step="0.1">
            </div>
            <div class="col-md-6">
                <label for="tinggi" class="form-label text-light">Tinggi Badan (cm):</label>
                <input type="number" id="tinggi" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 160" step="0.1">
            </div>
        </div>

        <!-- 2. Tensi: Sistolik & Diastolik -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="sistolik" class="form-label text-light">Tensi Sistolik (mmHg):</label>
                <input type="number" id="sistolik" class="form-control bg-dark text-white border-secondary" placeholder="Sistolik / Atas (ex: 120)">
            </div>
            <div class="col-md-6">
                <label for="diastolik" class="form-label text-light">Tensi Diastolik (mmHg):</label>
                <input type="number" id="diastolik" class="form-control bg-dark text-white border-secondary" placeholder="Diastolik / Bawah (ex: 80)">
            </div>
        </div>

        <!-- 3. Hemoglobin & Jenis Kelamin -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="jenis_kelamin" class="form-label text-light">Jenis Kelamin Siswa:</label>
                <select id="jenis_kelamin" class="form-select bg-dark text-white border-secondary">
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="hb" class="form-label text-light">Kadar Hemoglobin (Hb - g/dL):</label>
                <input type="number" id="hb" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 13.5" step="0.1">
            </div>
        </div>

        <!-- Tombol Hitung & Cek -->
        <button type="button" onclick="prosesCekKesehatan()" class="btn btn-purple w-100 py-2 fs-5">
            Proses & Hitung Hasil
        </button>

        <!-- Kotak Hasil Analisis -->
        <div id="hasilPemeriksaan" class="mt-4 p-3 rounded" style="display: none; background-color: #2a2a2a; border-left: 5px solid #7c3aed;">
            <h5 class="text-white mb-3">📋 Hasil Analisis Kesehatan Siswa:</h5>
            <div class="mb-2 text-light"><strong>1. Indeks Massa Tubuh (IMT):</strong> <span id="teksIMT" class="text-info">-</span></div>
            <div class="mb-2 text-light"><strong>2. Tekanan Darah (Tensi):</strong> <span id="teksTensi" class="text-warning">-</span></div>
            <div class="text-light"><strong>3. Hemoglobin (Hb):</strong> <span id="teksHb" class="text-success">-</span></div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="text-decoration-none text-purple">← Kembali ke Beranda Dashboard</a>
    </div>
</div>

<script>
    function prosesCekKesehatan() {
        let berat = parseFloat(document.getElementById('berat').value);
        let tinggiCm = parseFloat(document.getElementById('tinggi').value);
        let sistolik = parseInt(document.getElementById('sistolik').value);
        let diastolik = parseInt(document.getElementById('diastolik').value);
        let jk = document.getElementById('jenis_kelamin').value;
        let hb = parseFloat(document.getElementById('hb').value);

        // 1. Hitung IMT
        let statusIMT = "Belum diisi lengkap";
        if (berat && tinggiCm) {
            let tinggiM = tinggiCm / 100;
            let imt = berat / (tinggiM * tinggiM);
            let ketIMT = "";
            if (imt < 18.5) ketIMT = "Kurus (Berat badan kurang)";
            else if (imt < 25) ketIMT = "Normal (Ideal)";
            else if (imt < 30) ketIMT = "Gemuk (Kelebihan berat badan)";
            else ketIMT = "Obesitas";
            statusIMT = `${imt.toFixed(2)} - ${ketIMT}`;
        }

        // 2. Cek Tensi (Sistolik & Diastolik)
        let statusTensi = "Belum diisi lengkap";
        if (sistolik && diastolik) {
            if (sistolik < 90 || diastolik < 60) {
                statusTensi = `${sistolik}/${diastolik} mmHg - Hipotensi (Tekanan Darah Rendah)`;
            } else if (sistolik <= 120 && diastolik <= 80) {
                statusTensi = `${sistolik}/${diastolik} mmHg - Normal`;
            } else if (sistolik <= 129 && diastolik <= 80) {
                statusTensi = `${sistolik}/${diastolik} mmHg - Pra-Hipertensi`;
            } else if (sistolik <= 139 || diastolik <= 89) {
                statusTensi = `${sistolik}/${diastolik} mmHg - Hipertensi Derajat 1`;
            } else {
                statusTensi = `${sistolik}/${diastolik} mmHg - Hipertensi Derajat 2`;
            }
        }

        // 3. Cek Hemoglobin (Hb)
        let statusHb = "Belum diisi";
        if (!isNaN(hb)) {
            if (jk === 'L') {
                if (hb < 13.0) statusHb = `${hb} g/dL - Anemia (Rendah)`;
                else if (hb <= 17.5) statusHb = `${hb} g/dL - Normal`;
                else statusHb = `${hb} g/dL - Tinggi`;
            } else {
                if (hb < 12.0) statusHb = `${hb} g/dL - Anemia (Rendah)`;
                else if (hb <= 15.5) statusHb = `${hb} g/dL - Normal`;
                else statusHb = `${hb} g/dL - Tinggi`;
            }
        }

        // Tampilkan Hasil
        document.getElementById('teksIMT').innerText = statusIMT;
        document.getElementById('teksTensi').innerText = statusTensi;
        document.getElementById('teksHb').innerText = statusHb;
        document.getElementById('hasilPemeriksaan').style.display = 'block';
    }
</script>

</body>
</html>