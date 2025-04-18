<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $t['create']['title'] ?? 'Ajout d\'une recette' ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/form.js" defer></script>
</head>
<body>

<header>
  <h1><?= $t['create']['title'] ?? "Ajout d'une recette" ?></h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
  <section class="contact">
    <h2><?= $t['create']['heading'] ?? "Nouvelle recette" ?></h2>
    <form action="assets/php/saveRecipe.php" method="post" enctype="multipart/form-data">
      <label for="title"><?= $t['create']['form']['title'] ?? "Titre de la recette" ?></label>
      <input type="text" id="title" name="title" maxlength="100" required>
      <p></p>

      <label for="description"><?= $t['create']['form']['description'] ?? "Description" ?></label>
      <textarea id="description" name="description" rows="5" required></textarea>
      <p></p>

      <label for="thumbnail"><?= $t['create']['form']['thumbnail'] ?? "Image de la recette" ?></label>
      <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
      <p></p>

      <button type="submit" class="btn"><?= $t['core']['save'] ?? "Ajouter" ?></button>
    </form>
    <a href="recette.php" class="btn">Voir les Recettes</a>
  </section>
</main>

<footer>
  <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
