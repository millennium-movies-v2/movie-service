<?php

namespace Tests\Feature;

use App\Models\Director;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MovieTest extends TestCase
{
    use RefreshDatabase,WithFaker;
    public function test_that_a_successful_get_movies_returns_200_status_code(): void
    {
        $response = $this->get('/movies');

        $response->assertStatus(200);
    }

    public function test_that_get_movies_returns_well_structured_json()
    {
        $movie = Movie::factory()
            ->for(Director::factory())
            ->create();

        $genres = Genre::factory()->count(2)->create();

        $movie->genres()->attach($genres->pluck('id'));

        $response = $this->getJson('/movies');

        $response->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'release_date',
                        'duration',
                        'rating',
                        'synopsis',
                        'director' => [
                            'id',
                            'forename',
                            'surname',
                        ],
                        'genres' => [
                            '*' => [
                                'id',
                                'name',
                            ]
                        ]
                    ]
                ]
            ]);
    }

    public function test_that_get_movies_returns_empty_array_when_there_no_movies_in_the_database()
    {
        $response = $this->getJson('/movies');

        $response->assertJsonStructure([
            'data' => []
        ]);
    }

}
