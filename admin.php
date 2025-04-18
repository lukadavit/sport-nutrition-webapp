<?php
// Ce fichier représente la page d’administration du site.
// Il est uniquement accessible aux utilisateurs connectés.
// Si l’utilisateur n’est pas connecté, il est redirigé vers la page de connexion.

require_once 'php/session.php';

if (!$isLogged) {
    header('Location: /login.php');
    die();
}
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Sport & Sciences</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
  <h1>Page d'administration</h1>
  <p>Bienvenue dans l’espace administrateur. Cette section est réservée aux utilisateurs connectés.</p>
</main>

<footer>
  <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
