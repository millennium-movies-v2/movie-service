<?php

namespace App\Services;

use App\Repositories\Contracts\IMovieRepository;
use Illuminate\Support\Collection;

class MovieService
{
    public function __construct(
        protected IMovieRepository $movieRepository
    )
    {
    }

    public function listMovies(): Collection
    {
        return $this->movieRepository->getAll();
    }
}
