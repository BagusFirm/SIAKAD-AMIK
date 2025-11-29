<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'kapasitas',
        'tipe',
        'lokasi',
        'fasilitas',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
        'fasilitas' => 'array',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
