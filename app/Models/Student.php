<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'program_id',
        'angkatan',
        'ipk',
        'status',
    ];

    protected $casts = [
        'ipk' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function theses()
    {
        return $this->hasMany(Thesis::class);
    }

    public function alumni()
    {
        return $this->hasOne(Alumni::class);
    }

    // helper to get full name via user
    public function getNameAttribute()
    {
        return $this->user ? $this->user->name : null;
    }
}
