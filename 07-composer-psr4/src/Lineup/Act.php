<?php

// App\Lineup\Act staat in src/Lineup/Act.php: de namespace volgt de mappen.
namespace App\Lineup;

class Act
{
    public function __construct(
        public readonly string $name,
        public readonly string $stage,
        public readonly bool $headliner = false,
    ) {}

    public function intro(): string
    {
        return "{$this->name} op {$this->stage}";
    }
}
