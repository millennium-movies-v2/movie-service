<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovieResource;
use App\Services\MovieService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MovieController extends Controller
{

    public function __construct(
        protected MovieService $movieService
    )
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $movies = $this->movieService->listMovies();

        return MovieResource::collection($movies);
    }

}
