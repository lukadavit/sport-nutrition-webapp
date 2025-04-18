<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $t['calculator']['title'] ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/form.js" defer></script>
</head>

<body>

  <header>
    <h1>Sport et Sciences</h1>
    <?php include_once 'assets/php/navbar.php'; ?>
  </header>

  <main>
    <section class="calculateur-intro">
      <h2><?= $t['calculator']['intro_title'] ?></h2>
      <p><?= $t['calculator']['intro_text'] ?></p>
    </section>

    <section class="calculateur-form">
      <form action="" method="get">
        <label for="poids"><?= $t['calculator']['weight'] ?></label>
        <input type="number" name="poids" id="poids" required>

        <label for="taille"><?= $t['calculator']['height'] ?></label>
        <input type="number" name="taille" id="taille" required>

        <label for="age"><?= $t['calculator']['age'] ?></label>
        <input type="number" name="age" id="age" required>

        <label for="sexe"><?= $t['calculator']['gender'] ?></label>
        <select name="sexe" id="sexe">
          <option value="homme"><?= $t['calculator']['male'] ?></option>
          <option value="femme"><?= $t['calculator']['female'] ?></option>
        </select>

        <button type="submit" class="btn"><?= $t['calculator']['submit'] ?></button>
      </form>

      <?php if (isset($_GET['poids'], $_GET['taille'])): ?>
        <?php
        $taille_m = $_GET['taille'] / 100;
        $imc = round($_GET['poids'] / ($taille_m * $taille_m), 1);
        ?>
        <p class="calculateur-result"><?= $t['calculator']['result'] ?> <strong><?= $imc ?></strong></p>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
  </footer>

</body>

</html>
