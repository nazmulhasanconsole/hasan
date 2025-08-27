<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $table = 'themes';

    protected $fillable = [
        'name',
        'description',
        'version',
        'author',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];
}
