<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'address',
        'birth_date',
        'parents_phone_number',
        'registration_date',
        'class',
        'status',
    ];
}
