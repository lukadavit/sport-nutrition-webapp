<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculateur de Performance & Conseils</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header>
        <h1>Calculateur de Performance & Conseils</h1>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="Programme.html">Programmes d’Entraînement</a></li>
                <li><a href="Nutritions.php">Nutrition et Compléments</a></li>
                <li><a href="Perf_science.html">Performance et Science</a></li>
                <li><a href="Calculateur.php">Calculateur de Performance & Conseils</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="calculateur-intro">
            <h2>Évaluez votre condition physique</h2>
            <p>Renseignez vos informations et obtenez des conseils adaptés à votre objectif.</p>
        </section>

        <!-- Formulaire de calcul -->
        <section class="calculateur-form">
            <h2>Entrez vos informations</h2>
            <form id="formulaireCalcul">
                <label for="taille">Taille (cm) :</label>
                <input type="number" id="taille" name="taille" required>

                <label for="poids">Poids (kg) :</label>
                <input type="number" id="poids" name="poids" required>

                <label for="objectif">Objectif :</label>
                <select id="objectif" name="objectif">
                    <option value="prise_masse">Prise de masse</option>
                    <option value="perte_poids">Perte de poids</option>
                    <option value="force">Augmenter la force</option>
                    <option value="endurance">Améliorer l’endurance</option>
                </select>

                <button type="submit">Calculer</button>
            </form>
        </section>

        <!-- Section Résultat -->
        <section id="resultat" class="calculateur-result" style="display:none;">
            <h2>Résultats et Conseils</h2>
            <p id="conseil"></p>
        </section>

    </main>

    <footer>
        <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
    </footer>

</body>
</html>
