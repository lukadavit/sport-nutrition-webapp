<?php

require_once 'Recipe.php';

$recipe = new Recipe();

// Nettoyage des données envoyées
$title = htmlspecialchars($_POST['title'] ?? '');
$description = htmlspecialchars($_POST['description'] ?? '');

// Vérification simple des champs requis
if (strlen($title) > 100 || $title === '' || $description === '') {
    header('Location: /create.php');
    exit();
}

// Enregistrement de l'image
$thumbnail = $recipe->saveImg();

// Sauvegarde en base
$recipe->save($title, $description, $thumbnail);

$id = $recipe->save($title, $description, $thumbnail);
header("Location: /recette.php?id=$id");
exit();

