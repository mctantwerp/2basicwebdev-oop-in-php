<?php

namespace App;

class Nav
{
    public static function active(string $page, string $current): string
    {
        return $page === $current ? 'active' : '';
    }
}
