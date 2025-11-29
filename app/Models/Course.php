<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'sks',
        'semester',
        'program_id',
        'deskripsi',
    ];

    protected $casts = [
        'sks' => 'integer',
        'semester' => 'integer',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function krsItems()
    {
        return $this->hasMany(KrsItem::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
