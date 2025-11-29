<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'tahun_lulus',
        'ipk',
        'judul_ta',
        'status_pekerjaan',
        'catatan',
    ];

    protected $casts = [
        'tahun_lulus' => 'integer',
        'ipk' => 'float',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getTitleAttribute()
    {
        return $this->student->user->name ?? 'Unknown';
    }

}
