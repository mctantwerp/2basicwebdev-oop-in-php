<?php

require __DIR__ . '/autoload.php';

use App\Act;
use App\Nav;

header('Content-Type: text/plain; charset=utf-8');

$act = new Act('Lila Storm', 'Tent');
echo $act->intro(), "\n";

echo Nav::active('home', 'home'), "\n";

// Welke bestanden uit deze map zijn ingeladen? Act.php en Nav.php kwamen van de autoloader.
foreach (get_included_files() as $file) {
    if (str_starts_with($file, __DIR__)) {
        echo substr($file, strlen(__DIR__) + 1), "\n";
    }
}
