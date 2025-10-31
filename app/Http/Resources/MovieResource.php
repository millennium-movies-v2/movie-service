<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'release_date' => $this->release_date->toDateString(),
            'duration' => $this->duration,
            'rating' => $this->rating,
            'synopsis' => $this->synopsis,
            'director' => [
                'id' => $this->director->id,
                'forename' => $this->director->forename,
                'surname' => $this->director->surname,
            ],
            'genres' => $this->genres->map(fn ($genre) => [
                'id' => $genre->id,
                'name' => $genre->name,
            ]),
        ];
    }
}
