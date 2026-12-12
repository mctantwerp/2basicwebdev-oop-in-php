<?php

// PHP roept deze functie pas op wanneer je een class gebruikt die nog niet geladen is.
// PSR-4: App\Act wordt src/Act.php, App\Lineup\Act wordt src/Lineup/Act.php.
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/src/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
