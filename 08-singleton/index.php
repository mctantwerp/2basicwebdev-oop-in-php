<?php

header('Content-Type: text/plain; charset=utf-8');

// Extra: het singleton pattern. Er kan maar één instance van de class bestaan.
// Handig om te herkennen, zelf heb je het zelden nodig. Design patterns komen terug in The Agency.
class Cache
{
    private static ?Cache $instance = null;

    /** @var array<string, mixed> */
    private array $items = [];

    // private: new Cache() van buiten lukt niet.
    private function __construct() {}

    public static function getInstance(): Cache
    {
        if (self::$instance === null) {
            self::$instance = new Cache();
        }

        return self::$instance;
    }

    // Static snelkoppelingen, zodat je Cache::set() kan schrijven.
    public static function set(string $key, mixed $value): void
    {
        self::getInstance()->items[$key] = $value;
    }

    public static function get(string $key): mixed
    {
        return self::getInstance()->items[$key] ?? null;
    }
}

Cache::set('name', 'Sam Serrien');
echo Cache::get('name'), "\n";

var_dump(Cache::getInstance() === Cache::getInstance());

try {
    $cache = new Cache();
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
