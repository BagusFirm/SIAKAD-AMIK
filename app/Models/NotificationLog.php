<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $table = 'notifications_log';

    protected $fillable = [
        'type',
        'title',
        'body',
        'recipients',
        'channel',
        'status',
        'meta',
    ];

    protected $casts = [
        'recipients' => 'array',
        'meta' => 'array',
    ];
}
