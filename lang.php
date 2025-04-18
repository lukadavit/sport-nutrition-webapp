<?php

setcookie('lang', $_GET['lang'], time() + 3600 * 24 * 365, '/');
header('Location: /');
exit();