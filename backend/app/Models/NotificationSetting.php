<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    use HasFactory;

    protected $table = 'notification_settings';

    protected $fillable = [
        'notify_present',
        'notify_absent',
        'notify_late',
        'send_after_first_period',
        'notification_time',
    ];

    protected $casts = [
        'notify_present' => 'boolean',
        'notify_absent' => 'boolean',
        'notify_late' => 'boolean',
        'send_after_first_period' => 'boolean',
        'notification_time' => 'datetime',
    ];
}
