<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header>
        <h1>Contactez-nous</h1>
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

        <section class="contact-intro">
            <h2>Besoin d'informations ? Contactez-nous !</h2>
            <p>Remplissez le formulaire ci-dessous et nous vous répondrons rapidement.</p>
        </section>

        <!-- Formulaire de contact -->
        <section class="contact-form">
            <h2>Formulaire de Contact</h2>
            <form id="formulaireContact">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit">Envoyer</button>
            </form>
        </section>

    </main>

    <footer>
        <p>&copy; 2025 DAVITADZE. Tous droits réservés.</p>
    </footer>

</body>
</html>
