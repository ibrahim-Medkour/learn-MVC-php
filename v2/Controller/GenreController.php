<?php

declare(strict_types=1);

require_once __DIR__ . '/../Service/GenreService.php';

class GenreController
{
    private GenreService $genreService;

    public function __construct()
    {
        $this->genreService = new GenreService();
    }

    public function getAllGenres(): array
    {
        return $this->genreService->getAllGenres();
    }

    public function addGenre(array $data): bool
    {
        return $this->genreService->addGenre($data);
    }
}
