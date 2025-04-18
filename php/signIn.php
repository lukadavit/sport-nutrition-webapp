<?php

require_once '../php/Security.php'; 

$email = htmlspecialchars($_POST['email'] ?? '');
$passphrase = password_hash($_POST['passphrase'] ?? '', PASSWORD_DEFAULT);

$security = new Security();
$security->signIn($email, $passphrase);

header('Location: /');
exit();
