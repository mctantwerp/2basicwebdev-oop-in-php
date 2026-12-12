<?php

// Een class is de blauwdruk, een object maak je met new.
class Act
{
    public string $name;
    public string $stage;

    public function intro(): string
    {
        return "{$this->name} op {$this->stage}";
    }
}

class User
{
    public string $name;
    public string $email;

    // Een method die HTML maakt, escapet alles wat van buiten komt.
    public function mailto(): string
    {
        $name = htmlspecialchars($this->name);
        $email = htmlspecialchars($this->email);

        return "<a href=\"mailto:{$email}\">{$name}</a>";
    }
}

$lila = new Act();
$lila->name = 'Lila Storm';
$lila->stage = 'Tent';

$koraal = new Act();
$koraal->name = 'Kapitein Koraal';
$koraal->stage = 'Hoofdpodium';

$user = new User();
$user->name = '<marquee>Joske Vermeulen</marquee>';
$user->email = 'joske@tramazantlei.be';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>01 class</title>
</head>
<body>
    <h1>Line-up</h1>
    <ul>
        <li><?= htmlspecialchars($lila->intro()) ?></li>
        <li><?= htmlspecialchars($koraal->intro()) ?></li>
    </ul>

    <p>Contact: <?= $user->mailto() ?></p>
</body>
</html>
