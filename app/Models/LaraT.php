<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaraT extends Model
{
    use HasFactory;

    protected $table = 'laravel';

    protected $fillable = [
        'id',
        'name',
        'description'
    ];
}
