<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    protected $fillable = ['user_id', 'type', 'data', 'read_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

