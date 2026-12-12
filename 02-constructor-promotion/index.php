<?php

header('Content-Type: text/plain; charset=utf-8');

// Voor PHP 8: de property, de parameter en de toewijzing, elk apart.
class OldAct
{
    public string $name;
    public string $stage;

    public function __construct(string $name, string $stage)
    {
        $this->name = $name;
        $this->stage = $stage;
    }
}

// Sinds PHP 8: constructor property promotion.
// public (of private, protected, readonly) voor de parameter maakt er een property van.
class Act
{
    public function __construct(
        public string $name,
        public string $stage,
        public bool $headliner = false,
    ) {}
}

$old = new OldAct('Lila Storm', 'Tent');
var_dump($old);

$nachtploeg = new Act('De Nachtploeg', 'Hoofdpodium', true);
var_dump($nachtploeg);

// Named arguments: de volgorde maakt niet meer uit.
$lila = new Act(stage: 'Tent', name: 'Lila Storm');
var_dump($lila);

// Zonder argumenten: ArgumentCountError.
try {
    $nobody = new Act();
} catch (ArgumentCountError $e) {
    echo get_class($e), ': ', $e->getMessage(), "\n";
}
