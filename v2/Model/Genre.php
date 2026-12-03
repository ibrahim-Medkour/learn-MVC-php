<?php

declare(strict_types=1);

class Genre
{
    private ?int $id;
    private string $nom;
    private string $description;

    public function __construct(
        string $nom,
        string $description,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}