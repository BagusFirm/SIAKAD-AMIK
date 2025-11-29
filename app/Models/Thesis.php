<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thesis extends Model
{
    use HasFactory;

    protected $table = 'theses';

    protected $fillable = [
        'student_id',
        'judul',
        'supervisor_id',
        'status',
        'catatan',
        'file_proposal',
        'approved_by_dosen',
        'approved_by_dosen_at',
        'approved_by_admin',
        'approved_by_admin_at',
    ];

    protected $casts = [
        'approved_by_dosen_at' => 'datetime',
        'approved_by_admin_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(Lecturer::class, 'supervisor_id');
    }

    public function approvedByDosen()
    {
        return $this->belongsTo(User::class, 'approved_by_dosen');
    }

    public function approvedByAdmin()
    {
        return $this->belongsTo(User::class, 'approved_by_admin');
    }
}
