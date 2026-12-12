# OOP

Elk stuk hieronder heeft een map met een werkend voorbeeld. Tussen haakjes staat welke.

## Simple class (01-class)

### index.php

```php
<?php

class Act
{
    public string $name;
    public string $stage;

    public function intro(): string
    {
        return "{$this->name} op {$this->stage}";
    }
}

$lila = new Act();
$lila->name = 'Lila Storm';
$lila->stage = 'Tent';

echo $lila->intro(); // Lila Storm op Tent
```

`new` maakt een object, de pijl `->` haalt er iets uit. Binnen de class is `$this` het object waarop je de method oproept.

Maakt een method HTML, escape dan wat van buiten komt:

```php
public function mailto(): string
{
    $name = htmlspecialchars($this->name);
    $email = htmlspecialchars($this->email);

    return "<a href=\"mailto:{$email}\">{$name}</a>";
}
```

## Constructor en constructor property promotion (02-constructor-promotion)

### Voor PHP 8

```php
class Act
{
    public string $name;
    public string $stage;

    public function __construct(string $name, string $stage)
    {
        $this->name = $name;
        $this->stage = $stage;
    }
}
```

### Sinds PHP 8

Zet je `public`, `private`, `protected` of `readonly` voor een parameter van de constructor, dan maakt PHP er een property van en vult hij ze in.

```php
class Act
{
    public function __construct(
        public string $name,
        public string $stage,
        public bool $headliner = false,
    ) {}
}

$act = new Act('De Nachtploeg', 'Hoofdpodium', true);

// Named arguments: de volgorde maakt niet meer uit
$act = new Act(stage: 'Tent', name: 'Lila Storm');
```

Let op: zonder `public` (of `private`, `readonly`) voor de parameter is het gewoon een parameter, en bestaat `$act->name` niet.

## Visibility en readonly (03-visibility-readonly)

| | In de class zelf | In een subclass | Van buiten |
| --- | --- | --- | --- |
| `public` | ja | ja | ja |
| `protected` | ja | ja | nee |
| `private` | ja | nee | nee |

```php
class Todo
{
    private bool $done = false;

    public function __construct(public string $title) {}

    public function complete(): void
    {
        $this->done = true;
    }
}

$todo = new Todo('Herd installeren');
$todo->complete();    // mag
$todo->done = true;   // Error: Cannot access private property Todo::$done
```

`readonly` (sinds PHP 8.1): één keer een waarde, in de constructor, en daarna niet meer. Lezen mag iedereen. Ideaal voor een id.

```php
class Todo
{
    public function __construct(
        public readonly int $id,
        public string $title,
        public bool $done = false,
    ) {}
}

$todo = new Todo(1, 'Herd installeren');
$todo->id = 2; // Error: Cannot modify readonly property Todo::$id
```

## Setters en getters (04-property-hooks)

### Old way

```php
class User
{
    private string $email;

    public function getEmail(): string
    {
        return $this->email;
    }

    // Door via methods te gaan kunnen we onze input gaan valideren of bewerken
    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Ongeldig e-mailadres');
        }
        $this->email = $email;
    }
}
```

Een setter geeft niets terug, dus `void`. Met `string` als return type en geen `return` krijg je een TypeError.

### New way: property hooks (PHP 8.4)

```php
class User
{
    /*
     * Get en set staan meteen in de declaratie van de property
     */
    public string $email {
        set(string $value) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Ongeldig e-mailadres');
            }

            $this->email = strtolower($value);
        }
    }
}

$user = new User();
$user->email = 'Joske@Tramazantlei.be'; // de set loopt, ook al schrijf je gewoon =
```

```php
class User
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {}

    public string $fullName {
        get => "{$this->firstName} {$this->lastName}";
    }
}

$user = new User('John', 'Doe');
echo $user->fullName; // John Doe
```

Schrijf geen getters en setters op voorhand. Moet iets niet veranderen: `readonly`. Wil je valideren: een hook.

## Static methods (05-static)

Een static method hoort bij de class, niet bij een object. Geen `new`, je roept ze op met `::`. Handig voor helpers zonder eigen data.

```php
class Nav
{
    public static function active(string $page, string $current): string
    {
        return $page === $current ? 'active' : '';
    }
}
```

```php
<a href="?page=news" class="<?= Nav::active('news', $current) ?>">News</a>
```

In de class zelf gebruik je `self::` in plaats van `$this->`.

## Namespaces

```php
// src/Todo.php
namespace App;

class Todo { ... }
```

```php
// index.php
use App\Todo;

$todo = new Todo(1, 'Herd installeren');

// of voluit, zonder use
$todo = new App\Todo(1, 'Herd installeren');
```

Voor je eigen app is `App\` de afspraak, zoals in Laravel. In een namespace zoekt PHP elke class eerst in die namespace. Classes van PHP zelf (`PDO`, `Exception`) haal je binnen met `use PDO;`, anders krijg je `Class "App\PDO" not found`.

### PSR-4

- Eén class per bestand
- Het bestand heet zoals de class, met dezelfde hoofdletters: `Todo.php`
- De namespace volgt de mappen: `App\Lineup\Act` staat in `src/Lineup/Act.php`

Op je Mac en op Windows vindt PHP `src/lineup/act.php` ook. Op een Linux server niet.

## Autoloading (manually) (06-autoload-manual)

### autoload.php

```php
<?php

// PHP roept deze functie pas op wanneer je een class gebruikt die nog niet geladen is
spl_autoload_register(function (string $class): void {
    // App\Lineup\Act wordt src/Lineup/Act.php
    $file = __DIR__ . '/src/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
```

### index.php

```php
require __DIR__ . '/autoload.php';
```

## Autoloading (via composer.json) (07-composer-psr4)

### composer.json

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

```bash
composer dump-autoload
```

`composer init` kan ook, maar dan krijg je een namespace met je eigen naam erin. Met de hand is sneller.

### index.php

```php
require __DIR__ . '/vendor/autoload.php';
```

`vendor/` hoort in `.gitignore`. Na een clone: `composer install`. Een nieuwe class in `src/` vindt Composer vanzelf. `dump-autoload` moet alleen opnieuw als je het autoload blok in `composer.json` aanpast.

## Extra: singleton design pattern (08-singleton)

Zorgt ervoor dat er maar 1 instantie van een class kan bestaan.

```php
class Cache
{
    private static ?Cache $instance = null;

    private array $items = [];

    // private: new Cache() van buiten lukt niet
    private function __construct() {}

    public static function getInstance(): Cache
    {
        if (self::$instance === null) {
            self::$instance = new Cache();
        }

        return self::$instance;
    }

    // Static snelkoppelingen, zodat je Cache::set() kan schrijven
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
echo Cache::get('name');
```

Goed om te herkennen, zelf heb je het zelden nodig. Design patterns komen terug in The Agency.
