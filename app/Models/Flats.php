<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flats extends Model
{
    protected $fillable = [
        'name',
        'address',
        'mobile',
        'email',
        'hobbies',
        'place',
        'food'
    ];
}
