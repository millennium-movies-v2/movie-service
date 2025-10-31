<?php

namespace App\Models;

use Database\Factories\DirectorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Director extends Model
{
    /** @use HasFactory<DirectorFactory> */
    use HasFactory;

    protected $fillable = [
        'forename',
        'surname',
    ];

    public function movies(): HasMany
    {
        return $this->hasMany(Movie::class);
    }

}
