<?php

namespace KdG;

class StaticCache
{
    private static $instance = null;
    private $cache = [];

    /**
     * Private constructor to prevent direct instantiation.
     */
    private function __construct(){}

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new StaticCache();
        }

        return self::$instance;
    }

    public static function set($key, $value)
    {
        self::getInstance()->cache[$key] = $value;
    }

    public static function get($key)
    {
        $instance = self::getInstance();

        if (array_key_exists($key, $instance->cache)) {
            return $instance->cache[$key];
        }

        return null;
    }
}
