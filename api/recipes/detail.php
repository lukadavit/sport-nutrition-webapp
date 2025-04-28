<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/php/Recipe.php';

$recipe = new Recipe();

$id = $_GET['id'] ?? null;

header('Content-Type: application/json');

if ($id === null) {
    // Aucun ID fourni → retourner toutes les recettes
    echo json_encode($recipe->getAll());
    exit();
}

// Un ID est donné → retourner une seule recette
$data = $recipe->get($id);

if (!$data) {
    http_response_code(404);
    echo json_encode(['error' => 'Recette introuvable']);
    exit();
}

echo json_encode($data);
