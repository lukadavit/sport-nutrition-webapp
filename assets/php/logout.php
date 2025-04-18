<?php

// Déconnecte l'utilisateur
session_start();
session_destroy();
header('Location: /');
exit();
