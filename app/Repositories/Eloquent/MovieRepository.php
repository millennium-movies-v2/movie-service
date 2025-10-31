<?php

namespace App\Repositories\Eloquent;

use App\Models\Movie;
use App\Repositories\Contracts\IMovieRepository;
use Illuminate\Support\Collection;

class MovieRepository implements IMovieRepository
{
    protected array $relationships = [
        'director',
        'genres',
    ];

    public function getAll(): Collection
    {
        return Movie::query()->with($this->relationships)->get();
    }
}
