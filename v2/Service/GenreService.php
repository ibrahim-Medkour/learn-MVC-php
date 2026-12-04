<?php

declare(strict_types=1);

require_once __DIR__ . '/../Model/Genre.php';
require_once __DIR__ . '/BaseService.php';

class GenreService extends BaseService
{
    private Genre $genre;

    public function __construct()
    {
        $this->genre = new Genre("", "");
    }

    public function getAllGenres(): array
    {
        $genres = $this->genre->getAll();

        $result = [];

        foreach ($genres as $genre) {
            $result[] = [
                "id" => $genre["id"],
                "nom" => $genre["nom"],
                "description" => $genre["description"]
            ];
        }

        return $result;
    }

    public function addGenre(array $data): bool
    {
        if (
            empty(trim($data["nom"] ?? "")) ||
            empty(trim($data["description"] ?? ""))
        ) {
            throw new InvalidArgumentException(
                "Le nom et la description sont obligatoires."
            );
        }

        return $this->genre->insert(
            trim($data["nom"]),
            trim($data["description"])
        );
    }
}
