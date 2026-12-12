# OOP in PHP

De voorbeelden van Les 11 van Web Development Basics: classes, de constructor, visibility, static, namespaces en autoload. De uitleg staat op de [slides](https://slides.mctantwerp.be/nl/web-development-basics/11-oop) en in [cheatsheet.md](cheatsheet.md).

## Gebruiken

Clone in je Herd map:

```bash
git clone https://github.com/mctantwerp/2basicwebdev-oop-in-php.git oop-in-php
```

Surf naar [oop-in-php.test](http://oop-in-php.test). Je krijgt een lijst van alle voorbeelden.

Voor `07-composer-psr4` heb je eerst `vendor/` nodig:

```bash
cd oop-in-php/07-composer-psr4
composer install
```

Je hebt PHP 8.4 of hoger nodig (property hooks bestaan pas sinds 8.4). Welke versie je project gebruikt, zie je in Herd.

## De voorbeelden

| Map | Wat |
| --- | --- |
| `01-class` | Een class, objecten, methods en `$this`, en een method die HTML maakt en escapet |
| `02-constructor-promotion` | `__construct`, constructor property promotion en named arguments |
| `03-visibility-readonly` | `private` en `readonly` |
| `04-property-hooks` | Getters en setters, en hetzelfde met property hooks |
| `05-static` | Een static helper voor de actieve link in je menu |
| `06-autoload-manual` | `spl_autoload_register` met PSR-4, zonder Composer |
| `07-composer-psr4` | Hetzelfde met Composer en `vendor/autoload.php` |
| `08-singleton` | Extra: het singleton pattern |

Elke map draait op zichzelf. Open de code naast de pagina in je browser en verander gerust wat.

Je todo app omzetten naar OOP doe je in je eigen todo repo, op een branch `oop`. De opdracht staat op de slides.
