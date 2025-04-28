<?php

require_once __DIR__ . '/../locales/trad.php';
require_once __DIR__ . '/../../php/session.php';
?>
<nav>
    <ul>
        <li><a href="/index.php"><?= $t['nav']['home'] ?></a></li>
        <li><a href="/programmes.php"><?= $t['nav']['programs'] ?></a></li>
        <li><a href="/Nutritions.php"><?= $t['nav']['nutrition'] ?></a></li>
        <li><a href="/create.php"><?= $t['nav']['create'] ?></a></li>
        <li><a href="/perf-science.php"><?= $t['nav']['performance'] ?></a></li>
        <li><a href="/Calculateur.php"><?= $t['nav']['calculator'] ?></a></li>
        <li><a href="/contact.php"><?= $t['nav']['contact'] ?></a></li>
        <?php if ($isLogged): ?>
            <li><a href="/assets/php/logout.php"><?= $t['nav']['logout'] ?></a></li>
            <li><a href="/admin.php"><?= $t['nav']['admin'] ?></a></li>
        <?php else: ?>
            <li><a href="/login.php"><?= $t['nav']['login'] ?></a></li>
            <li><a href="/register.php"><?= $t['nav']['register'] ?></a></li>
        <?php endif; ?>
        <li>
            <a href="/lang.php?lang=fr">🇫🇷</a>
            <a href="/lang.php?lang=en">🇬🇧</a>
        </li>
    </ul>
</nav>
