<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programme Masse</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
    <section class="programme-intro">
        <h1>Programme Prise de Masse</h1>
        <p>Un programme pour construire du muscle efficacement, avec un volume d'entraînement optimisé.</p>
    </section>

    <section class="programme-image" style="text-align: center">
        <img src="assets/img/masse.jpg" alt="Image prise de masse">
    </section>

    <section class="programme-table">
        <table>
            <thead>
                <tr>
                    <th>Semaine</th>
                    <th>Type d'entraînement</th>
                    <th>Séries</th>
                    <th>Repos</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1–2</td>
                    <td>Hypertrophie (6–12 reps)</td>
                    <td>4–5</td>
                    <td>60–90 sec</td>
                </tr>
                <tr>
                    <td>3–4</td>
                    <td>Split haut/bas</td>
                    <td>5</td>
                    <td>90–120 sec</td>
                </tr>
                <tr>
                    <td>5–6</td>
                    <td>Pyramidal</td>
                    <td>5–6</td>
                    <td>90 sec</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="programme-deux">
        <p class="centered-text">
            Une alimentation riche en calories de qualité est essentielle pour accompagner ce programme. Veillez à ajuster vos apports en protéines, glucides et lipides.
        </p>
    </section>
</main>

<footer>
    <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
