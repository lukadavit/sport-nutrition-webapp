<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programme Force</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Sport et Sciences</h1>
        <?php include_once 'assets/php/navbar.php'; ?>
    </header>

    <main>
        <section class="programme-intro">
            <h1>Programme Force</h1>
            <p>Un programme structuré pour améliorer votre force maximale à travers des cycles d'entraînement progressifs.</p>
        </section>

        <section class="programme-image" style="text-align: center">
            <img src="assets/img/force.jpg" alt="Force Training Image">
        </section>

        <section class="programme-table">
            <table>
                <thead>
                    <tr>
                        <th>Semaine</th>
                        <th>Objectif</th>
                        <th>Volume</th>
                        <th>Intensité</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1–2</td>
                        <td>Adaptation</td>
                        <td>5x5</td>
                        <td>80%</td>
                    </tr>
                    <tr>
                        <td>3–4</td>
                        <td>Intensification</td>
                        <td>5x3</td>
                        <td>85%</td>
                    </tr>
                    <tr>
                        <td>5–6</td>
                        <td>Pic de force</td>
                        <td>5x2</td>
                        <td>90%</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="programme-deux">
            <p class="centered-text">
                Ce programme repose sur des mouvements polyarticulaires (squat, développé couché, soulevé de terre).
                Repos complet entre les séries (3 à 5 minutes). Échauffement obligatoire.
            </p>
        </section>


    </main>

    <footer>
        <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
    </footer>

</body>

</html>