<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseDAO.php';

class GenreDAO extends BaseDAO
{
    public function getAll(): array
    {
        $sql = "SELECT * FROM genres";

        $stmt = $this->connection->query($sql);

        return $stmt->fetchAll();
    }

    public function insert(string $nom, string $description): bool
    {
        $sql = "INSERT INTO genres (nom, description)
                VALUES (:nom, :description)";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'description' => $description
        ]);
    }
}
