<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_obat'   => 'required',
            'jenis'       => 'required',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required',
            'kedaluwarsa' => 'nullable|date',
        ];
    }

    private function back(string $msg)
    {
        return redirect()->to(route('dashboard') . '#obat')->with('success', $msg);
    }

    public function index()
    {
        return redirect()->to(route('dashboard') . '#obat');
    }

    public function store(Request $request)
    {
        Medicine::create($request->validate($this->rules()));
        return $this->back('Data obat berhasil ditambahkan.');
    }

    public function update(Request $request, Medicine $medicine)
    {
        $medicine->update($request->validate($this->rules()));
        return $this->back('Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return $this->back('Data obat berhasil dihapus.');
    }
}