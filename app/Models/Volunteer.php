<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    protected $fillable = [
        'name',
        'age',
        'gender',
        'experience',
        'availability',
        'join_date',
        'image',
        'mobile',
        'email',
        'skills',
    ];
}
