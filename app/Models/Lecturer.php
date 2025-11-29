<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lecturer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nidn',
        'gelar',
        'program_id',
        'phone',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function thesesSupervised()
    {
        return $this->hasMany(Thesis::class, 'supervisor_id');
    }

    public function krsItems()
    {
        return $this->hasMany(KrsItem::class);
    }
}
