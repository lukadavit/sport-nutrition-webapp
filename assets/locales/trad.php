<?php

if (isset($_COOKIE['lang']) && $_COOKIE['lang'] === 'en') {
    require_once 'en.php';
} else {
    require_once 'fr.php';
}