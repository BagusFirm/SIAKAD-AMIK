<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'semester',
        'lecturer_id',
        'room_id',
        'day',
        'start_time',
        'end_time',
        'type',
        'pertemuan_total',
        'kapasitas',
        'academic_year',
    ];

    protected $casts = [
        'start_time' => 'string',
        'end_time' => 'string',
        'pertemuan_total' => 'integer',
        'kapasitas' => 'integer',
    ];

    public function students()
{
    return $this->belongsToMany(Student::class, 'schedule_student', 'schedule_id', 'student_id');
}

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
