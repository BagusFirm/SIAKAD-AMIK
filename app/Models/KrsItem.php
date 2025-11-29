<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KrsItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'krs_id',
        'course_id',
        'lecturer_id',
        'kelas',
        'sks',
    ];

    public function krs()
    {
        return $this->belongsTo(Krs::class);
    }

    public function getTitleAttribute()
    {
        return $this->course->name ?? 'KRS Item';
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }
}
