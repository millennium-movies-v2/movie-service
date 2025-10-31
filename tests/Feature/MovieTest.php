<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MovieTest extends TestCase
{
    public function test_that_a_successful_get_movies_returns_200_status_code(): void
    {
        $response = $this->get('/movies');

        $response->assertStatus(200);
    }
}
