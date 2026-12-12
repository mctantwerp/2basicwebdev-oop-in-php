<?php

namespace App;

class Act
{
    public function __construct(
        public readonly string $name,
        public readonly string $stage,
    ) {}

    public function intro(): string
    {
        return "{$this->name} op {$this->stage}";
    }
}
