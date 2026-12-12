<?php

// Een static method hoort bij de class, niet bij een object. Geen new nodig.
class Nav
{
    public static function active(string $page, string $current): string
    {
        return $page === $current ? 'active' : '';
    }
}

$current = $_GET['page'] ?? 'home';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>05 static</title>
    <style>.active { font-weight: bold; color: crimson; }</style>
</head>
<body>
    <nav>
        <a href="?page=home" class="<?= Nav::active('home', $current) ?>">Home</a>
        <a href="?page=news" class="<?= Nav::active('news', $current) ?>">News</a>
        <a href="?page=contact" class="<?= Nav::active('contact', $current) ?>">Contact</a>
    </nav>
</body>
</html>
