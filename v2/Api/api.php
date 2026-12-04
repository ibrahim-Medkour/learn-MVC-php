<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Controller/GenreController.php';

$controller = new GenreController();

$method = $_SERVER['REQUEST_METHOD'];

try {

    // GET : récupérer tous les genres
    if ($method === 'GET') {

        $genres = $controller->getAllGenres();

        echo json_encode([
            'success' => true,
            'data' => $genres
        ], JSON_UNESCAPED_UNICODE);

    }

    // POST : ajouter un genre
    elseif ($method === 'POST') {

        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Données JSON invalides.'
            ]);

            exit;
        }

        $success = $controller->addGenre($data);

        http_response_code(201);

        echo json_encode([
            'success' => $success,
            'message' => 'Genre ajouté avec succès.'
        ], JSON_UNESCAPED_UNICODE);

    }

    // Méthode HTTP non autorisée
    else {

        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Méthode HTTP non autorisée.'
        ]);

    }

} catch (InvalidArgumentException $e) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Une erreur interne est survenue.'
    ], JSON_UNESCAPED_UNICODE);

}
