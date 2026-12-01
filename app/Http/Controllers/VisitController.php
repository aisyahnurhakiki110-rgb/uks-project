<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VisitController extends Controller
{
    private function rules(): array
    {
        return [
            'student_id'  => 'required|exists:students,id',
            'waktu'       => 'required|date',
            'keluhan'     => 'required|string|max:255',
            'tindakan'    => 'required|string|max:255',
            'medicine_id' => 'nullable|exists:medicines,id',
            'jumlah_obat' => 'nullable|integer|min:1|required_with:medicine_id',
            'status'      => 'required|in:Kembali ke Kelas,Istirahat,Dirujuk,Pulang',
        ];
    }

    private function kurangiStok(array $data): void
    {
        if (empty($data['medicine_id'])) {
            return;
        }
        $obat = Medicine::lockForUpdate()->findOrFail($data['medicine_id']);
        if ($obat->stok < $data['jumlah_obat']) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok {$obat->nama_obat} tidak cukup (sisa {$obat->stok}).",
            ]);
        }
        $obat->decrement('stok', $data['jumlah_obat']);
    }

    private function kembalikanStok(Visit $visit): void
    {
        if ($visit->medicine_id && $visit->jumlah_obat) {
            Medicine::whereKey($visit->medicine_id)->increment('stok', $visit->jumlah_obat);
        }
    }

    public function index()
    {
        return redirect(route('dashboard') . '#kunjungan');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $this->kurangiStok($data);
            Visit::create($data);
        });

        return redirect(route('dashboard') . '#kunjungan')->with('success', 'Kunjungan berhasil dicatat.');
    }

    public function update(Request $request, Visit $visit)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data, $visit) {
            $this->kembalikanStok($visit);
            $this->kurangiStok($data);
            $visit->update($data);
        });

        return redirect(route('dashboard') . '#kunjungan')->with('success', 'Kunjungan berhasil diperbarui.');
    }

    public function destroy(Visit $visit)
    {
        DB::transaction(function () use ($visit) {
            $this->kembalikanStok($visit);
            $visit->delete();
        });

        return redirect(route('dashboard') . '#kunjungan')->with('success', 'Data kunjungan dihapus.');
    }
}