<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    use HasFactory;

   protected $fillable = [
    'student_id', 'waktu', 'keluhan', 'tindakan',
    'medicine_id', 'jumlah_obat', 'status',
];

public function medicine(): BelongsTo
{
    return $this->belongsTo(Medicine::class);
}

    protected $casts = [
        // Format ini cocok dengan <input type="datetime-local">,
        // jadi tombol Edit (data-item JSON) bisa mengisi field waktu dengan benar.
        'waktu'       => 'datetime:Y-m-d\TH:i',
        'jumlah_obat' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}