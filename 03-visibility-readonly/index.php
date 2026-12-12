<?php

header('Content-Type: text/plain; charset=utf-8');

// private: alleen de class zelf mag eraan.
class Todo
{
    private bool $done = false;

    public function __construct(public string $title) {}

    public function complete(): void
    {
        $this->done = true;
    }

    public function isDone(): bool
    {
        return $this->done;
    }
}

// readonly: één keer een waarde, in de constructor, en daarna niet meer.
class Act
{
    public function __construct(
        public readonly string $name,
        public readonly string $stage,
    ) {}
}

$todo = new Todo('Herd installeren');
$todo->complete();
var_dump($todo->isDone());

try {
    $todo->done = false;
} catch (Error $e) {
    echo 'Van buiten: ', $e->getMessage(), "\n";
}

$act = new Act('Lila Storm', 'Tent');
echo $act->name, "\n";

try {
    $act->stage = 'Hoofdpodium';
} catch (Error $e) {
    echo 'readonly: ', $e->getMessage(), "\n";
}
