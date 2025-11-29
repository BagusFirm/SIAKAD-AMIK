<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeWeight extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'uas',
        'uts',
        'tugas',
        'absensi',
        'created_by',
    ];

    protected $casts = [
        'uas' => 'float',
        'uts' => 'float',
        'tugas' => 'float',
        'absensi' => 'float',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
