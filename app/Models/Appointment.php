<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'contact_no',
        'alternate_contact_no',
        'age',
        'gender',
        'concerns',
        'appointment_date',
        'time_slot'
    ];
}
