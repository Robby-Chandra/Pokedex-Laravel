<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    // telling laravel which columns are safe to insert data into
    protected $fillable = [
        'name',
        'type',
        'hp'
    ];
}
