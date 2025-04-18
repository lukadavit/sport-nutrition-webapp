<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programme Endurance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
    <section class="programme-intro">
        <h1>Programme Endurance</h1>
        <p>Un plan pour développer votre capacité cardiovasculaire, réduire la fatigue et gagner en efficacité.</p>
    </section>

    <section class="programme-image" style="text-align: center">
        <img src="assets/img/endurance.jpg" alt="Endurance Training Image">
    </section>

    <section class="programme-table">
        <table>
            <thead>
                <tr>
                    <th>Semaine</th>
                    <th>Type d'effort</th>
                    <th>Durée</th>
                    <th>Fréquence</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1–2</td>
                    <td>Footing</td>
                    <td>30 min</td>
                    <td>3 fois / semaine</td>
                </tr>
                <tr>
                    <td>3–4</td>
                    <td>Interval Training</td>
                    <td>45 min</td>
                    <td>4 fois / semaine</td>
                </tr>
                <tr>
                    <td>5–6</td>
                    <td>Sortie longue</td>
                    <td>60–90 min</td>
                    <td>2 fois + 1 HIIT</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="programme-deux">
        <p class="centered-text">
            N'oubliez pas l'hydratation et l'échauffement avant chaque séance. Ce programme est idéal pour les sports d'endurance comme la course, le cyclisme ou la natation.
        </p>
    </section>
</main>

<footer>
    <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
