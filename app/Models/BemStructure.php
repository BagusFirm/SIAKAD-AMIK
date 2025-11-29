<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BemStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_period',
        'periode_mulai',
        'periode_selesai',
        'ketua_user_id',
        'anggota',
    ];

    protected $casts = [
        'periode_mulai' => 'integer',
        'periode_selesai' => 'integer',
        'anggota' => 'array',
    ];

    public function ketua()
    {
        return $this->belongsTo(User::class, 'ketua_user_id');
    }
}
