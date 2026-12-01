<?php

namespace App\Services;

class HealthAssessor
{
    public const STATUS = [
        0 => 'Sehat',
        1 => 'Perlu Perhatian',
        2 => 'Perlu Pemeriksaan Dokter',
        3 => 'Segera Rujuk ke Dokter/IGD',
    ];

    public const KB = [
        'imt' => [
            'judul'   => 'IMT (Indeks Massa Tubuh)',
            'rentang' => 'Sangat kurus < 17,0 · Kurus 17,0–18,4 · Normal 18,5–25,0 · Gemuk 25,1–27,0 · Obesitas > 27,0',
            'kategori' => [
                'Sangat Kurus' => ['level' => 2,
                    'penjelasan' => 'Berat badan jauh di bawah ideal (gizi kurang berat). Berisiko lemas, daya tahan tubuh turun, anemia, dan gangguan pertumbuhan.',
                    'solusi' => [
                        'Periksakan ke puskesmas/dokter untuk mencari penyebab (kurang asupan, cacingan, penyakit kronis, atau gangguan makan).',
                        'Makan teratur 3 kali sehari ditambah selingan bergizi (telur, ikan, tempe, tahu, susu, kacang-kacangan).',
                        'Timbang berat badan setiap bulan untuk memantau kenaikannya.',
                    ]],
                'Kurus' => ['level' => 1,
                    'penjelasan' => 'Berat badan di bawah normal (gizi kurang). Dapat membuat mudah lelah dan mudah sakit.',
                    'solusi' => [
                        'Tingkatkan asupan makanan bergizi seimbang: karbohidrat, protein hewani/nabati, sayur, dan buah.',
                        'Jangan melewatkan sarapan dan tambahkan selingan sehat di antara jam makan.',
                        'Pastikan tidur cukup dan periksa ke puskesmas bila berat badan tidak naik.',
                    ]],
                'Normal' => ['level' => 0,
                    'penjelasan' => 'Berat badan sesuai dengan tinggi badan.',
                    'solusi' => ['Pertahankan makan seimbang dan aktif bergerak.', 'Ukur berat dan tinggi badan secara rutin.']],
                'Gemuk' => ['level' => 1,
                    'penjelasan' => 'Berat badan berlebih. Jika dibiarkan meningkatkan risiko menjadi obesitas, tekanan darah tinggi, dan diabetes tipe 2.',
                    'solusi' => [
                        'Kurangi minuman manis, gorengan, dan makanan cepat saji; perbanyak sayur, buah, dan air putih.',
                        'Aktif bergerak setiap hari (olahraga, jalan kaki, bersepeda) dan kurangi waktu duduk/layar.',
                        'Hindari diet ekstrem; konsultasikan ke tenaga gizi bila perlu.',
                    ]],
                'Obesitas' => ['level' => 2,
                    'penjelasan' => 'Kelebihan berat badan yang berat. Risiko tinggi hipertensi, diabetes tipe 2, kolesterol tinggi, gangguan sendi, dan gangguan tidur.',
                    'solusi' => [
                        'Konsultasi ke dokter/ahli gizi untuk program penurunan berat badan yang aman dan bertahap.',
                        'Atur pola makan: batasi makanan tinggi gula, lemak, dan garam; perbanyak serat.',
                        'Olahraga rutin sesuai kemampuan; periksa juga tekanan darah dan gula darah secara berkala.',
                    ]],
            ],
        ],

        'tensi' => [
            'judul'   => 'Tekanan Darah (Tensi) / Darah Tinggi',
            'rentang' => 'Hipotensi < 90/60 · Normal < 120/80 · Pra-hipertensi 120–139/80–89 · Hipertensi tahap 1 140–159/90–99 · Tahap 2 ≥ 160/100 · Krisis ≥ 180/120 (mmHg)',
            'kategori' => [
                'Hipotensi' => ['level' => 1,
                    'penjelasan' => 'Tekanan darah rendah. Bisa karena dehidrasi, belum sarapan, kurang tidur, anemia, atau berdiri terlalu cepat. Gejala: pusing, berkunang-kunang, lemas.',
                    'solusi' => [
                        'Cukup minum air putih dan jangan lewatkan sarapan.',
                        'Bangun atau berdiri perlahan; bila pusing, berbaring dengan kaki lebih tinggi.',
                        'Periksa ke dokter bila sering pingsan atau pusing berulang.',
                    ]],
                'Normal' => ['level' => 0,
                    'penjelasan' => 'Tekanan darah dalam batas normal.',
                    'solusi' => ['Pertahankan pola hidup sehat dan olahraga teratur.']],
                'Pra-Hipertensi' => ['level' => 1,
                    'penjelasan' => 'Tekanan darah mulai di atas normal. Belum disebut hipertensi, tetapi berisiko naik bila gaya hidup tidak diperbaiki.',
                    'solusi' => [
                        'Kurangi garam (batas anjuran WHO kurang dari 5 gram atau sekitar 1 sendok teh per hari) dan makanan olahan.',
                        'Olahraga teratur, jaga berat badan ideal, tidur cukup, dan kelola stres.',
                        'Ukur ulang tensi beberapa hari berikutnya dalam keadaan tenang.',
                    ]],
                'Hipertensi Tahap 1' => ['level' => 2,
                    'penjelasan' => 'Darah tinggi (hipertensi) tahap awal. Sering tanpa gejala, tetapi dalam jangka panjang merusak jantung, otak, ginjal, dan mata.',
                    'solusi' => [
                        'Ulangi pengukuran pada hari yang berbeda dalam keadaan istirahat; diagnosis tidak ditegakkan dari satu kali ukur.',
                        'Periksakan ke dokter/puskesmas. Pada remaja, dokter perlu mencari penyebabnya.',
                        'Ubah gaya hidup: kurangi garam, perbanyak sayur dan buah, olahraga, turunkan berat badan bila berlebih, hindari rokok.',
                        'Obat hanya diberikan dokter sesuai resep; jangan membeli atau menghentikan obat sendiri.',
                    ]],
                'Hipertensi Tahap 2' => ['level' => 2,
                    'penjelasan' => 'Darah tinggi derajat lebih berat dengan risiko komplikasi yang lebih besar.',
                    'solusi' => [
                        'Segera periksakan ke dokter untuk pemeriksaan lanjutan dan penentuan terapi.',
                        'Lakukan perubahan gaya hidup seperti pada hipertensi tahap 1 dan kontrol tekanan darah rutin.',
                        'Minum obat hanya sesuai resep dan jadwal kontrol dokter.',
                    ]],
                'Krisis Hipertensi' => ['level' => 3,
                    'penjelasan' => 'Tekanan darah sangat tinggi dan berbahaya. Dapat menyebabkan stroke, serangan jantung, atau kerusakan organ.',
                    'solusi' => [
                        'Istirahatkan siswa, ukur ulang setelah sekitar 5 menit.',
                        'Bila tetap tinggi, atau ada nyeri dada, sesak napas, sakit kepala hebat, penglihatan kabur, lemah satu sisi tubuh, atau bicara pelo, segera bawa ke IGD.',
                        'Jangan memberi obat tanpa petunjuk tenaga medis.',
                    ]],
            ],
        ],

        'hb' => [
            'judul'   => 'Hemoglobin (Hb)',
            'rentang' => 'Perempuan normal 12,0–15,5 g/dL · Laki-laki normal 13,0–17,5 g/dL · Anemia ringan di bawah batas normal · Sedang < 11 · Berat < 8 g/dL',
            'kategori' => [
                'Normal' => ['level' => 0,
                    'penjelasan' => 'Kadar hemoglobin dalam batas normal.',
                    'solusi' => ['Pertahankan makanan bergizi, terutama sumber zat besi.']],
                'Anemia Ringan' => ['level' => 1,
                    'penjelasan' => 'Kurang darah derajat ringan. Penyebab tersering adalah kekurangan zat besi (misalnya pada remaja putri yang haid). Gejala: lemas, pucat, mudah lelah, sulit konsentrasi.',
                    'solusi' => [
                        'Konsumsi makanan kaya zat besi: hati ayam/sapi, daging, ikan, telur, kacang-kacangan, sayuran hijau tua.',
                        'Tambahkan sumber vitamin C (jeruk, jambu) agar zat besi lebih mudah diserap; hindari teh/kopi saat makan.',
                        'Ikuti program tablet tambah darah (TTD) remaja putri dari sekolah/puskesmas dan periksa ulang Hb.',
                    ]],
                'Anemia Sedang' => ['level' => 2,
                    'penjelasan' => 'Kurang darah derajat sedang. Perlu dicari penyebabnya (kurang zat besi, cacingan, perdarahan, atau penyakit lain).',
                    'solusi' => [
                        'Periksakan ke dokter/puskesmas untuk menentukan penyebab dan terapi.',
                        'Perbaiki asupan makanan kaya zat besi dan vitamin C.',
                        'Suplemen zat besi sebaiknya sesuai anjuran tenaga kesehatan; periksa ulang Hb sesuai jadwal.',
                    ]],
                'Anemia Berat' => ['level' => 3,
                    'penjelasan' => 'Kurang darah berat. Dapat menyebabkan sesak, jantung berdebar, pusing hebat, bahkan pingsan.',
                    'solusi' => [
                        'Segera rujuk ke dokter/fasilitas kesehatan untuk pemeriksaan dan penanganan.',
                        'Siswa sebaiknya beristirahat dan tidak melakukan aktivitas berat sampai diperiksa.',
                    ]],
                'Hemoglobin Tinggi' => ['level' => 1,
                    'penjelasan' => 'Hemoglobin di atas normal. Bisa karena dehidrasi, merokok, tinggal di dataran tinggi, atau kondisi lain.',
                    'solusi' => [
                        'Cukupi minum air putih lalu periksa ulang.',
                        'Bila tetap tinggi, konsultasikan ke dokter untuk mencari penyebabnya.',
                    ]],
            ],
        ],

        'asam_urat' => [
            'judul'   => 'Asam Urat',
            'rentang' => 'Perempuan normal ≤ 6,0 mg/dL · Laki-laki normal ≤ 7,0 mg/dL',
            'kategori' => [
                'Normal' => ['level' => 0,
                    'penjelasan' => 'Kadar asam urat dalam batas normal.',
                    'solusi' => ['Pertahankan pola makan seimbang dan cukup minum air putih.']],
                'Asam Urat Tinggi' => ['level' => 2,
                    'penjelasan' => 'Hiperurisemia. Bila kristal asam urat menumpuk di sendi dapat menimbulkan gout: nyeri, bengkak, dan merah pada sendi (sering di jempol kaki).',
                    'solusi' => [
                        'Batasi jeroan, daging merah, kerang/seafood tertentu, sarden, minuman manis, dan alkohol.',
                        'Banyak minum air putih dan jaga berat badan ideal.',
                        'Periksa ulang dan konsultasikan ke dokter; obat penurun asam urat hanya sesuai resep, bukan dibeli sendiri.',
                        'Bila sendi nyeri dan bengkak, segera periksa ke dokter.',
                    ]],
            ],
        ],
    ];

    public static function hitungImt(float $bb, float $tb): float
    {
        $m = $tb / 100;
        return round($bb / ($m * $m), 1);
    }

    public static function kategoriImt(float $imt): string
    {
        return match (true) {
            $imt < 17.0  => 'Sangat Kurus',
            $imt < 18.5  => 'Kurus',
            $imt <= 25.0 => 'Normal',
            $imt <= 27.0 => 'Gemuk',
            default      => 'Obesitas',
        };
    }

    public static function kategoriTensi(?int $s, ?int $d): ?string
    {
        if ($s === null || $d === null) return null;
        if ($s >= 180 || $d >= 120) return 'Krisis Hipertensi';
        if ($s >= 160 || $d >= 100) return 'Hipertensi Tahap 2';
        if ($s >= 140 || $d >= 90)  return 'Hipertensi Tahap 1';
        if ($s >= 120 || $d >= 80)  return 'Pra-Hipertensi';
        if ($s < 90 || $d < 60)     return 'Hipotensi';
        return 'Normal';
    }

    public static function kategoriHb(?float $hb, bool $laki): ?string
    {
        if ($hb === null) return null;
        $min = $laki ? 13.0 : 12.0;
        $max = $laki ? 17.5 : 15.5;
        if ($hb < 8)    return 'Anemia Berat';
        if ($hb < 11)   return 'Anemia Sedang';
        if ($hb < $min) return 'Anemia Ringan';
        if ($hb > $max) return 'Hemoglobin Tinggi';
        return 'Normal';
    }

    public static function kategoriAsamUrat(?float $au, bool $laki): ?string
    {
        if ($au === null) return null;
        return $au > ($laki ? 7.0 : 6.0) ? 'Asam Urat Tinggi' : 'Normal';
    }

    /** Hitung IMT, kategori, level, dan hasil akhir dari input yang sudah divalidasi. */
    public static function assess(array $in, string $jenisKelamin): array
    {
        $laki = stripos($jenisKelamin, 'laki') !== false;
        $imt  = self::hitungImt((float) $in['berat_badan'], (float) $in['tinggi_badan']);

        $s  = isset($in['sistolik'])  ? (int) $in['sistolik']  : null;
        $d  = isset($in['diastolik']) ? (int) $in['diastolik'] : null;
        $hb = isset($in['hemoglobin']) ? (float) $in['hemoglobin'] : null;
        $au = isset($in['asam_urat'])  ? (float) $in['asam_urat']  : null;

        $kat = [
            'imt'       => self::kategoriImt($imt),
            'tensi'     => self::kategoriTensi($s, $d),
            'hb'        => self::kategoriHb($hb, $laki),
            'asam_urat' => self::kategoriAsamUrat($au, $laki),
        ];
        $label = ['imt' => 'IMT', 'tensi' => 'Tensi', 'hb' => 'Hemoglobin', 'asam_urat' => 'Asam urat'];
        $nilai = [
            'imt'       => number_format($imt, 1),
            'tensi'     => "$s/$d mmHg",
            'hb'        => "$hb g/dL",
            'asam_urat' => "$au mg/dL",
        ];

        $level = 0; $parts = []; $abn = [];
        foreach ($kat as $aspek => $k) {
            if ($k === null) continue;
            $lv = self::KB[$aspek]['kategori'][$k]['level'];
            $level = max($level, $lv);
            $parts[] = "{$label[$aspek]} {$nilai[$aspek]} ($k)";
            if ($lv > 0) $abn[] = "{$label[$aspek]} ($k)";
        }

        $daftar = implode(', ', $abn);
        $kesimpulan = match ($level) {
            0 => 'Seluruh hasil pemeriksaan dalam batas normal. Pertahankan pola hidup sehat.',
            1 => "Ada hasil yang perlu diperhatikan: $daftar. Perbaiki pola makan dan aktivitas, lalu pantau kembali.",
            2 => "Ada hasil di luar batas normal: $daftar. Disarankan memeriksakan diri ke puskesmas atau dokter.",
            3 => "Ada hasil yang berisiko tinggi: $daftar. Segera rujuk ke dokter atau fasilitas kesehatan.",
        };

        return [
            'imt'                => $imt,
            'kategori_imt'       => $kat['imt'],
            'kategori_tensi'     => $kat['tensi'],
            'kategori_hb'        => $kat['hb'],
            'kategori_asam_urat' => $kat['asam_urat'],
            'level_akhir'        => $level,
            'status_akhir'       => self::STATUS[$level],
            'hasil_akhir'        => implode('; ', $parts) . '. ' . $kesimpulan,
        ];
    }

    /** Rincian penjelasan penyakit dan solusi untuk satu catatan pemeriksaan. */
    public static function detail($h): array
    {
        $map = [
            'imt'       => [$h->kategori_imt, number_format($h->imt, 1) . " (BB {$h->berat_badan} kg, TB {$h->tinggi_badan} cm)"],
            'tensi'     => [$h->kategori_tensi, "{$h->sistolik}/{$h->diastolik} mmHg"],
            'hb'        => [$h->kategori_hb, "{$h->hemoglobin} g/dL"],
            'asam_urat' => [$h->kategori_asam_urat, "{$h->asam_urat} mg/dL"],
        ];

        $rows = [];
        foreach ($map as $aspek => [$kat, $nilai]) {
            if (!$kat) continue;
            $info = self::KB[$aspek]['kategori'][$kat];
            $rows[] = [
                'aspek'      => self::KB[$aspek]['judul'],
                'nilai'      => $nilai,
                'kategori'   => $kat,
                'level'      => $info['level'],
                'penjelasan' => $info['penjelasan'],
                'solusi'     => $info['solusi'],
            ];
        }
        return $rows;
    }
}