<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerInput extends Model
{
    protected $fillable = [
        'age',
        'interest',
        'skills',
        'favorite_subject'
    ];
}

