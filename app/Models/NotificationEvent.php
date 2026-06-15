<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationEvent extends Model
{
    protected $table = "notification_events";

    protected $fillable = ["notification_id", "user_id", "event", "meta"];

    protected $casts = [
        "meta" => "array",
    ];
}
