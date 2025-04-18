<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programmes d'entraînement</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
    <section class="programme-intro">
        <h1>Choisissez votre programme</h1>
        <p>Sélectionnez un programme d'entraînement adapté à vos objectifs :</p>
    </section>

    <section class="programme-list">
        <div class="programme-un">
            <h3>Programme Force</h3>
            <p>Augmentez votre force maximale avec des exercices polyarticulaires et un suivi structuré.</p>
            <a href="programme-force.php" class="btn">Voir le programme</a>
        </div>

        <div class="programme-un">
            <h3>Programme Endurance</h3>
            <p>Améliorez votre capacité cardiovasculaire avec des séances variées d'endurance.</p>
            <a href="programme-endurance.php" class="btn">Voir le programme</a>
        </div>

        <div class="programme-un">
            <h3>Programme Masse</h3>
            <p>Optimisez votre prise de masse musculaire avec un volume adapté et une alimentation ciblée.</p>
            <a href="programme-masse.php" class="btn">Voir le programme</a>
        </div>

        <div class="programme-un">
            <h3>Programme Perte de poids</h3>
            <p>Brûlez les graisses efficacement avec un programme combinant HIIT, cardio et renforcement.</p>
            <a href="programme-perte.php" class="btn">Voir le programme</a>
        </div>
    </section>
</main>

<footer>
    <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
