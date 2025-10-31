<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface IMovieRepository
{
    public function getAll(): Collection;
}
