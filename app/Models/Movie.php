<?php

namespace App\Models;

use Database\Factories\MovieFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /** @use HasFactory<MovieFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'release_date',
        'duration',
        'director_id',
        'rating',
        'synopsis',
    ];

    protected $casts = [
        'release_date' => 'date',
        'duration' => 'integer',
        'rating' => 'float',
    ];
}
