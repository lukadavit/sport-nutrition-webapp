<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/assets/php/Recipe.php';

$offset = intval($_GET['offset'] ?? 0);
$limit = intval($_GET['limit'] ?? 3);

$recipe = new Recipe();
$data = $recipe->getAllLimited($limit, $offset);

header('Content-Type: application/json');
echo json_encode($data);
