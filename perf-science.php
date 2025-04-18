<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Performance & Science</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>Sport et Sciences</h1>
  <?php include_once 'assets/php/navbar.php'; ?>
</header>

<main>
  <!-- Introduction à la Performance et Science -->
  <section class="perf-intro">
            <h2>Améliorez vos performances grâce à la science</h2>
            <p>Comprendre les principes scientifiques derrière la performance sportive permet d'optimiser l'entraînement et la récupération.</p>
            <div class="perf-image">
                <img src="assets/img/performance.jpg" alt="Science et performance sportive">
            </div>
        </section>

        <!-- Section 1 : Physiologie et biomécanique -->
        <section class="perf-section">
            <h2>Physiologie & Biomécanique</h2>
            <p>Les performances athlétiques dépendent des principes de la physiologie humaine et de la biomécanique :</p>
            <ul>
                <li><strong>VO2 Max :</strong> Capacité maximale d’oxygène utilisée pendant l'effort.</li>
                <li><strong>Fibre musculaire :</strong> Différence entre fibres lentes (endurance) et rapides (explosivité).</li>
                <li><strong>Entraînement neuro-musculaire :</strong> Importance de la connexion cerveau-muscle.</li>
            </ul>
        </section>

        <!-- Section 2 : Récupération et Prévention des Blessures -->
        <section class="perf-section">
            <h2>Récupération & Prévention des Blessures</h2>
            <p>Une bonne récupération réduit les blessures et améliore la progression :</p>
            <ul>
                <li><strong>Sommeil :</strong> Facteur clé de la récupération musculaire.</li>
                <li><strong>Hydratation :</strong> Éviter la déshydratation pour maintenir la performance.</li>
                <li><strong>Étirements et mobilité :</strong> Prévenir les blessures et améliorer l’amplitude de mouvement.</li>
            </ul>
        </section>

        <!-- Section 3 : Optimisation de l’Entraînement -->
        <section class="perf-section">
            <h2>Optimisation de l’Entraînement</h2>
            <p>Adopter des stratégies basées sur des études scientifiques :</p>
            <ul>
                <li><strong>Périodisation :</strong> Alterner phases de volume et intensité pour éviter le surmenage.</li>
                <li><strong>Repos entre séries :</strong> 1 min pour l’endurance, 3-5 min pour la force.</li>
                <li><strong>Entraînement mental :</strong> Visualisation et concentration pour améliorer la performance.</li>
            </ul>
        </section>

        <!-- Tableau récapitulatif -->
        <section class="perf-table">
            <h2>Tableau des Principes Clés</h2>
            <table>
                <thead>
                    <tr>
                        <th>Facteur</th>
                        <th>Impact sur la Performance</th>
                        <th>Conseils</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>VO2 Max</td>
                        <td>Augmente l'endurance</td>
                        <td>Entraînement fractionné</td>
                    </tr>
                    <tr>
                        <td>Force Maximale</td>
                        <td>Améliore la puissance</td>
                        <td>5x5 à 85-90% du 1RM</td>
                    </tr>
                    <tr>
                        <td>Récupération</td>
                        <td>Diminue la fatigue</td>
                        <td>8h de sommeil, hydratation</td>
                    </tr>
                    <tr>
                        <td>Périodisation</td>
                        <td>Évite le surentraînement</td>
                        <td>Cycle de 4-6 semaines</td>
                    </tr>
                </tbody>
            </table>
        </section>
</main>

<footer>
  <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
</footer>

</body>
</html>
