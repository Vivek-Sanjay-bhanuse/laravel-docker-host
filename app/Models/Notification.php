<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'heading',
        'message',
        'type',
        'is_read'
    ];
}
