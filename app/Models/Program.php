<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi mass-assignment (aman untuk create/update)
    protected $fillable = [
        'division_id',
        'name',
        'description',
        'start_date',
        'end_date',
    ];

    // Relasi: tiap Program punya satu Division
    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
