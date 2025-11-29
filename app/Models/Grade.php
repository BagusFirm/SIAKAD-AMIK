<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'semester',
        'uts',
        'uas',
        'tugas',
        'absensi_percent',
        'final_score',
        'grade',
        'recorded_by',
    ];

    protected $casts = [
        'uts' => 'float',
        'uas' => 'float',
        'tugas' => 'float',
        'absensi_percent' => 'float',
        'final_score' => 'float',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
