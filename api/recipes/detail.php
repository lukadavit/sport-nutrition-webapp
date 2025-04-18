<?php
require_once __DIR__ . '/../../php/Recipe.php';

$recipe = new Recipe();

$id = $_GET['id'] ?? null;

if ($id === null) {
    http_response_code(400);
    echo json_encode(['error' => 'ID manquant']);
    exit();
}

$data = $recipe->get($id);

if (!$data) {
    http_response_code(404);
    echo json_encode(['error' => 'Recette introuvable']);
    exit();
}

header('Content-Type: application/json');
echo json_encode($data);
