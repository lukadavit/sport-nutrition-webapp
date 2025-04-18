<?php

session_start(); 

require_once 'Security.php';

$security = new Security();
$isLogged = $security->login($_POST['email'], $_POST['passphrase']);

if ($isLogged) {
    $_SESSION['isLogged'] = 'true'; // Stocker le login dans la session
    header('Location: /');
} else {
    header('Location: /login.php?error=true');
}
exit();
