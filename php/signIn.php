<?php
require_once '../assets/php/Security.php';

$email = htmlspecialchars($_POST['email'] ?? '');
$passphrase = password_hash($_POST['passphrase'] ?? '', PASSWORD_DEFAULT);

try {
    $security = new Security();
    $security->signIn($email, $passphrase);

    // Succès -> redirection vers l’accueil
    header('Location: /');
    exit();
} catch (PDOException $e) {
    // Si l'erreur est "email déjà utilisé"
    if ($e->getCode() === '23000') { // Code erreur SQL UNIQUE constraint
        header('Location: /register.php?error=exists');
        exit();
    } else {
        // Autre erreur PDO plus grave
        echo "Erreur lors de l'inscription : " . $e->getMessage();
        exit();
    }
}
