<?php
namespace App\Http\Controllers;

use App\Models\HealthCheck;
use Illuminate\Http\Request;

class HealthCheckController extends Controller
{
   private function data(Request $r): array
{
    $d = $r->validate([
        'student_id' => 'required|exists:students,id',
        'tanggal'    => 'required|date',
        'tinggi'     => 'required|numeric|min:50|max:250',
        'berat'      => 'required|numeric|min:10|max:200',
        'sistolik'   => 'nullable|integer|min:50|max:260|required_with:diastolik',
        'diastolik'  => 'nullable|integer|min:30|max:160|required_with:sistolik',
        'asam_urat'  => 'nullable|numeric|min:0.5|max:20',
        'hemoglobin' => 'nullable|numeric|min:3|max:25',
        'gula_darah' => 'nullable|integer|min:20|max:700|required_with:jenis_gula',
        'jenis_gula' => 'nullable|in:Puasa,Sewaktu|required_with:gula_darah',
        'catatan'    => 'nullable|string|max:255',
    ]);
    [$d['imt'], $d['kategori']] = HealthCheck::hitung($d['tinggi'], $d['berat']);
    return $d;
}

    private function back(string $msg)
    {
        return redirect(route('dashboard') . '#kesehatan')->with('success', $msg);
    }

    public function index() { return redirect(route('dashboard') . '#kesehatan'); }

    public function store(Request $r)
    {
        HealthCheck::create($this->data($r));
        return $this->back('Data cek kesehatan berhasil ditambahkan.');
    }

    public function update(Request $r, HealthCheck $health_check)
    {
        $health_check->update($this->data($r));
        return $this->back('Data cek kesehatan berhasil diperbarui.');
    }

    public function destroy(HealthCheck $health_check)
    {
        $health_check->delete();
        return $this->back('Data cek kesehatan berhasil dihapus.');
    }
}