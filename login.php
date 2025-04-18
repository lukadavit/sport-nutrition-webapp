<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $t['login']['login'] ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/form.js" defer></script>
</head>

<body>

  <header>
    <h1>Sport et Sciences</h1>
    <?php include_once 'assets/php/navbar.php'; ?>
  </header>

  <main>
    <section class="login">
      <h1><?= $t['login']['login'] ?></h1>
      <form action="assets/php/login.php" method="post">
        <label for="email"><?= $t['login']['email'] ?></label>
        <input type="email" name="email" id="email" required>
        <p></p>

        <label for="passphrase"><?= $t['login']['passphrase'] ?></label>
        <input type="password" name="passphrase" id="passphrase" required>
        <p></p>

        <button type="submit"><?= $t['login']['login'] ?></button><br>

        <p style="margin-top: 15px;">
          <?= $t['login']['noaccount'] ?? 'Pas encore de compte ?' ?>
          <a href="/register.php"><?= $t['login']['register'] ?? 'Créer un compte' ?></a>
        </p>
      </form>

      <?php if (isset($_GET['error'])): ?>
        <p class="error">Email ou mot de passe incorrect.</p>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
  </footer>

</body>

</html>