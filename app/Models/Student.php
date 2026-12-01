<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['nis', 'nama', 'jenis_kelamin', 'kelas'];

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
}