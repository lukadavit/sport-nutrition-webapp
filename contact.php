<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $t['contact']['title'] ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/form.js" defer></script>
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
  <section class="contact">
    <h1><?= $t['contact']['heading'] ?></h1>
    <p><?= $t['contact']['intro'] ?></p>

    <form action="" method="post">
      <label for="nom"><?= $t['contact']['name'] ?></label>
      <input type="text" name="nom" id="nom" required>
      <p></p>

      <label for="email"><?= $t['contact']['email'] ?></label>
      <input type="email" name="email" id="email" required>
      <p></p>

      <label for="message"><?= $t['contact']['message'] ?></label>
      <textarea name="message" id="message" rows="6" required></textarea>
      <p></p>

      <button type="submit"><?= $t['contact']['submit'] ?></button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
      <p class="success"><?= $t['contact']['success'] ?></p>
    <?php endif; ?>
  </section>
</main>

<footer>
  <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
