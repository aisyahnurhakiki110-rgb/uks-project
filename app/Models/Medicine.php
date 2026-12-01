<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = ['nama_obat', 'jenis', 'stok', 'satuan', 'kedaluarsa'];

    protected $casts = [
        'kedaluarsa' => 'date',
    ];
}