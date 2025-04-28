<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $t['register']['title'] ?? 'Inscription' ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/form.js" defer></script>
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
  <section class="register">
    <h1><?= $t['register']['heading'] ?? 'Créer un compte' ?></h1>

    <!-- Message d'erreur si email existe déjà -->
    <?php if (isset($_GET['error']) && $_GET['error'] === 'exists'): ?>
      <p class="error">Cet email est déjà utilisé. Veuillez en choisir un autre.</p>
    <?php endif; ?>

    <form action="php/signIn.php" method="post">
      <label for="email"><?= $t['register']['email'] ?? 'Email' ?></label>
      <input type="email" name="email" id="email" required>
      <p></p>

      <label for="passphrase"><?= $t['register']['passphrase'] ?? 'Mot de passe' ?></label>
      <input type="password" name="passphrase" id="passphrase" required>
      <p></p>

      <button type="submit"><?= $t['register']['submit'] ?? "S'inscrire" ?></button>
    </form>
  </section>
</main>

<footer>
  <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
