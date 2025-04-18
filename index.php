<?php
require_once 'php/session.php';
require_once 'assets/locales/trad.php';
?>

<!DOCTYPE html>
<html lang="<?= $_COOKIE['lang'] ?? 'fr' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport,Sciences et Nutrition</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Sport,Sciences et Nutrition</h1>
        <?php include_once 'assets/php/navbar.php'; ?>
    </header>

    <main>
        <section class="presentation">
            <h2>Bienvenue sur Sport,Sciences et Nutrition</h2>
            <p>
                Découvrez les dernières actualités sportives, des conseils en nutrition, des programmes d'entraînement personnalisés et des analyses scientifiques pour améliorer votre performance. Que vous soyez un athlète professionnel ou un amateur passionné, notre site est là pour vous guider.
            </p>
            <a href="programmes.php" class="btn">Découvrez nos programmes</a>
        </section>

        <section class="articles-recents">
            <h2>Articles Récents</h2>
            <div class="articles-container">
                <article>
                    <img src="assets/img/run.jpg" alt="Entraînement fractionné">
                    <div class="article-content">
                        <h3>Les bienfaits de l'entraînement fractionné</h3>
                        <p>
                            L'entraînement fractionné, ou HIIT, est une méthode efficace pour brûler des calories et améliorer votre condition physique en un temps record.
                        </p>
                        <a href="https://www.nike.com/fr/a/bienfaits-entrainement-fractionne-running" target="_blank" class="btn">Lire l'article</a>
                    </div>
                </article>
                <article>
                    <img src="assets/img/proteine.jpg" alt="Nutrition et protéines">
                    <div class="article-content">
                        <h3>Nutrition : les protéines essentielles</h3>
                        <p>
                            Les protéines jouent un rôle crucial dans la récupération musculaire. Apprenez quelles sont les meilleures sources de protéines et comment les intégrer à votre alimentation.
                        </p>
                        <a href="https://www.sante-et-nutrition.com/essentiel-proteines/" target="_blank" class="btn">Lire l'article</a>
                    </div>
                </article>
                <article>
                    <img src="assets/img/recuperation.webp" alt="Science de la récupération">
                    <div class="article-content">
                        <h3>La science derrière la récupération</h3>
                        <p>
                            La récupération est tout aussi importante que l'entraînement. Explorez les méthodes scientifiques pour l'optimiser.
                        </p>
                        <a href="https://innutswetrust.fr/optimiser-recuperation-et-performance-top-10-des-solutions/" target="_blank" class="btn">Lire l'article</a>
                    </div>
                </article>
            </div>
        </section>

        <section class="articles-recents">
            <h2>Projets Sport & Sciences</h2>
            <div id="project-list" class="articles-container"></div>

            <div style="text-align: center; margin-top: 20px;">
                <button id="load-more" class="btn">Voir plus de projets</button>
            </div>
        </section>

        <script type="module" src="/assets/js/loadProjects.js"></script>


        <aside>
            <h2>Prêt à transformer votre performance ?</h2>
            <p>
                Rejoignez notre communauté et accédez à des ressources exclusives pour atteindre vos objectifs sportifs et scientifiques.
            </p>
            <a href="contact.php" class="btn">Contactez-nous</a>
        </aside>
    </main>

    <footer>
        <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
    </footer>

</body>

</html>