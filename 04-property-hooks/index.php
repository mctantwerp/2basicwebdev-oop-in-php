<?php

header('Content-Type: text/plain; charset=utf-8');

// Property hooks bestaan sinds PHP 8.4. Op een oudere versie is dit een parse error.

// De klassieke manier: private property, een getter en een setter.
class OldUser
{
    private string $email;

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Ongeldig e-mailadres');
        }
        $this->email = $email;
    }
}

// Met hooks: de set en de get staan op de property zelf.
class User
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {}

    public string $email {
        set(string $value) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Ongeldig e-mailadres');
            }
            $this->email = strtolower($value);
        }
    }

    public string $fullName {
        get => "{$this->firstName} {$this->lastName}";
    }
}

$old = new OldUser();
$old->setEmail('joske@tramazantlei.be');
echo $old->getEmail(), "\n";

$user = new User('Joske', 'Vermeulen');
$user->email = 'Joske@Tramazantlei.be';
echo $user->email, "\n";
echo $user->fullName, "\n";

try {
    $user->email = 'joske';
} catch (InvalidArgumentException $e) {
    echo 'Fout: ', $e->getMessage(), "\n";
}
