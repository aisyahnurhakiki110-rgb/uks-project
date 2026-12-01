<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function rules(): array
    {
        return [
            'nis'           => 'required',
            'nama'          => 'required',
            'jenis_kelamin' => 'required',
            'kelas'         => 'required',
        ];
    }

    private function back(string $msg)
    {
        return redirect()->to(route('dashboard') . '#siswa')->with('success', $msg);
    }

    public function index()
    {
        return redirect()->to(route('dashboard') . '#siswa');
    }

    public function store(Request $request)
    {
        Student::create($request->validate($this->rules()));
        return $this->back('Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules()));
        return $this->back('Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return $this->back('Data siswa berhasil dihapus.');
    }
}