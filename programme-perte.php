<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programme Perte de Poids</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
    <section class="programme-intro">
        <h1>Programme Perte de Poids</h1>
        <p>Un programme pour brûler les graisses, affiner la silhouette et améliorer le métabolisme.</p>
    </section>

    <section class="programme-image" style="text-align: center">
        <img src="assets/img/perte.jpg" alt="Programme perte de poids">
    </section>

    <section class="programme-table">
        <table>
            <thead>
                <tr>
                    <th>Semaine</th>
                    <th>Activité principale</th>
                    <th>Durée</th>
                    <th>Fréquence</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1–2</td>
                    <td>Cardio modéré</td>
                    <td>30 min</td>
                    <td>4 fois / semaine</td>
                </tr>
                <tr>
                    <td>3–4</td>
                    <td>HIIT + renfo</td>
                    <td>45 min</td>
                    <td>4–5 fois / semaine</td>
                </tr>
                <tr>
                    <td>5–6</td>
                    <td>Combinaison HIIT / LISS</td>
                    <td>60 min</td>
                    <td>5 fois / semaine</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="programme-deux">
        <p class="centered-text">
            L'alimentation est cruciale pour la perte de poids. Assurez-vous d'être en déficit calorique tout en conservant des apports protéiques suffisants.
        </p>
    </section>
</main>

<footer>
    <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
