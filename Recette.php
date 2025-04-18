<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recette du jour</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/getRecipe.js" type="module" defer></script>
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
  <section class="recette-display">
    <h1>Recette du jour</h1>
    <div id="recette-container">
      <!-- Contenu injecté dynamiquement par getRecipe.js -->
    </div>
  </section>
</main>

<footer>
  <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
