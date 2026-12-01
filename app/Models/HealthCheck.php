<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthCheck extends Model
{
    protected $fillable = [
        'student_id','tanggal','tinggi','berat','imt','kategori','catatan',
        'sistolik','diastolik','asam_urat','hemoglobin','gula_darah','jenis_gula',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'tinggi' => 'float', 'berat' => 'float', 'imt' => 'float',
        'asam_urat' => 'float', 'hemoglobin' => 'float',
    ];

    public function student() { return $this->belongsTo(Student::class); }

    public static function hitung(float $tinggi, float $berat): array
    {
        $m = $tinggi / 100;
        $imt = round($berat / ($m * $m), 1);
        $kategori = $imt < 18.5 ? 'Kurus' : ($imt < 25 ? 'Normal' : ($imt < 30 ? 'Gemuk' : 'Obesitas'));
        return [$imt, $kategori];
    }

    public function getLevelAttribute(): int
    {
        return ['Normal' => 0, 'Kurus' => 1, 'Gemuk' => 2, 'Obesitas' => 3][$this->kategori] ?? 0;
    }

    /** Mengembalikan [teks status, level 0-3] atau null kalau tidak diisi. */
    public function status(string $p): ?array
    {
        switch ($p) {
            case 'tensi':
                $s = $this->sistolik; $d = $this->diastolik;
                if (!$s || !$d) return null;
                if ($s < 90 || $d < 60)   return ['Rendah', 1];
                if ($s >= 140 || $d >= 90) return ['Hipertensi', 3];
                if ($s >= 120 || $d >= 80) return ['Pra-hipertensi', 2];
                return ['Normal', 0];
            case 'asam_urat':
                $v = $this->asam_urat;
                if ($v === null) return null;
                if ($v < 2.4) return ['Rendah', 1];
                if ($v > 7.0) return ['Tinggi', 3];
                return ['Normal', 0];
            case 'hemoglobin':
                $v = $this->hemoglobin;
                if ($v === null) return null;
                if ($v < 12)  return ['Rendah (anemia)', 3];
                if ($v > 16)  return ['Tinggi', 2];
                return ['Normal', 0];
            case 'gula':
                $v = $this->gula_darah;
                if (!$v) return null;
                if ($this->jenis_gula === 'Puasa') {
                    if ($v < 70)  return ['Rendah', 1];
                    if ($v < 100) return ['Normal', 0];
                    if ($v < 126) return ['Pra-diabetes', 2];
                    return ['Tinggi', 3];
                }
                if ($v < 70)  return ['Rendah', 1];
                if ($v < 140) return ['Normal', 0];
                if ($v < 200) return ['Pra-diabetes', 2];
                return ['Tinggi', 3];
        }
        return null;
        {
    if ($p === 'imt') {
        return [
            'Kurus'    => ['Gizi kurang (underweight)', 'Berat badan kurang dari ideal. Risiko: mudah lelah, daya tahan tubuh rendah, kurang gizi.'],
            'Gemuk'    => ['Berat badan berlebih (overweight)', 'Risiko meningkat untuk diabetes, hipertensi, dan penyakit jantung.'],
            'Obesitas' => ['Obesitas', 'Risiko tinggi diabetes tipe 2, hipertensi, dan gangguan sendi.'],
        ][$this->kategori] ?? null;
    }

    $st = $this->status($p);
    if (!$st || $st[1] === 0) return null;

    $map = [
        'tensi' => [
            'Rendah'         => ['Hipotensi', 'Tekanan darah rendah. Gejala: pusing, lemas, mudah pingsan.'],
            'Pra-hipertensi' => ['Pra-hipertensi', 'Tekanan darah mulai di atas normal; berisiko menjadi hipertensi. Kurangi garam, rutin bergerak.'],
            'Hipertensi'     => ['Hipertensi (darah tinggi)', 'Tekanan darah tinggi. Bisa merusak jantung, ginjal, dan pembuluh darah.'],
        ],
        'asam_urat' => [
            'Rendah' => ['Hipourisemia', 'Kadar asam urat rendah; jarang berbahaya, tapi perlu dicek penyebabnya.'],
            'Tinggi' => ['Hiperurisemia (risiko Gout)', 'Asam urat tinggi dapat memicu nyeri sendi (gout). Batasi jeroan, seafood, dan minuman manis.'],
        ],
        'hemoglobin' => [
            'Rendah (anemia)' => ['Anemia', 'Kadar Hb rendah. Gejala: pucat, lemas, sulit konsentrasi. Perbanyak makanan kaya zat besi.'],
            'Tinggi'          => ['Polisitemia', 'Hb di atas normal; bisa karena dehidrasi atau kondisi lain, perlu pemeriksaan lanjut.'],
        ],
        'gula' => [
            'Rendah'       => ['Hipoglikemia', 'Gula darah terlalu rendah. Gejala: gemetar, keringat dingin, pusing. Berikan makanan/minuman manis.'],
            'Pra-diabetes' => ['Pra-diabetes', 'Gula darah di atas normal tapi belum diabetes. Atur pola makan dan aktivitas.'],
            'Tinggi'       => ['Diabetes melitus', 'Gula darah tinggi. Perlu pemeriksaan dokter untuk memastikan diagnosis.'],
        ],
    ];

    return $map[$p][$st[0]] ?? null;
}
    }
}

/** Mengembalikan [nama kondisi, penjelasan edukasi] atau null jika normal/kosong. */
