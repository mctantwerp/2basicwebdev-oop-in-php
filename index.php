<?php

// Lijst van de voorbeelden: elke map met een nummer ervoor.
$examples = glob(__DIR__ . '/[0-9][0-9]-*', GLOB_ONLYDIR);
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>OOP in PHP</title>
</head>
<body>
    <h1>OOP in PHP</h1>
    <p>De voorbeelden van Les 11. De uitleg staat in <a href="https://github.com/mctantwerp/2basicwebdev-oop-in-php/blob/main/cheatsheet.md">cheatsheet.md</a> en op de <a href="https://slides.mctantwerp.be/nl/web-development-basics/11-oop">slides</a>.</p>
    <ul>
        <?php foreach ($examples as $example): ?>
            <?php $name = basename($example); ?>
            <li><a href="<?= htmlspecialchars(rawurlencode($name)) ?>/"><?= htmlspecialchars($name) ?></a></li>
        <?php endforeach ?>
    </ul>
</body>
</html>
