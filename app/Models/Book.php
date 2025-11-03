<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    //
    use HasFactory;

    protected $fillable = [ // Mass assignable attributes
        'user_id',
        'title',
        'author',
        'year',
        'description',
    ];
}
