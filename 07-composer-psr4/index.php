<?php

if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    http_response_code(500);
    exit('Eerst composer install in de map 07-composer-psr4.');
}

require __DIR__ . '/vendor/autoload.php';

use App\Lineup\Act;
use App\Nav;

$current = $_GET['page'] ?? 'lineup';

$lineup = [
    new Act('De Nachtploeg', 'Hoofdpodium', true),
    new Act('Kapitein Koraal', 'Hoofdpodium'),
    new Act('Lila Storm', 'Tent'),
    new Act('Vlinders in Beton', 'Tent'),
];
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>07 Composer en PSR-4</title>
    <style>.active { font-weight: bold; color: crimson; }</style>
</head>
<body>
    <nav>
        <a href="?page=lineup" class="<?= Nav::active('lineup', $current) ?>">Line-up</a>
        <a href="?page=tickets" class="<?= Nav::active('tickets', $current) ?>">Tickets</a>
    </nav>

    <h1>Line-up</h1>
    <ul>
        <?php foreach ($lineup as $act): ?>
            <li>
                <?= htmlspecialchars($act->intro()) ?>
                <?php if ($act->headliner): ?><strong>headliner</strong><?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
</body>
</html>
