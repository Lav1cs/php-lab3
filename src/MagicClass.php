<?php

namespace App;

/**
 * Класс со всеми магическими методами.
 * Каждый метод выводит своё имя (__FUNCTION__).
 */
class MagicClass
{
    public function __construct()
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __destruct()
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __call($name, $arguments)
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public static function __callStatic($name, $arguments)
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __get($name)
    {
        echo __FUNCTION__ . PHP_EOL;
        return null;
    }

    public function __set($name, $value)
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __isset($name)
    {
        echo __FUNCTION__ . PHP_EOL;
        return false;
    }

    public function __unset($name)
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __sleep()
    {
        echo __FUNCTION__ . PHP_EOL;
        return [];
    }

    public function __wakeup()
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __serialize()
    {
        echo __FUNCTION__ . PHP_EOL;
        return [];
    }

    public function __unserialize(array $data)
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __toString()
    {
        return __FUNCTION__;
    }

    public function __invoke()
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public static function __set_state(array $properties)
    {
        echo __FUNCTION__ . PHP_EOL;
        return new static();
    }

    public function __clone()
    {
        echo __FUNCTION__ . PHP_EOL;
    }

    public function __debugInfo()
    {
        echo __FUNCTION__ . PHP_EOL;
        return ['method' => __FUNCTION__];
    }
}
