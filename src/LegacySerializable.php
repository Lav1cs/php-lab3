<?php

namespace App;

/**
 * Класс только со «старыми» методами сериализации.
 * В MagicClass методы __sleep и __wakeup перекрываются __serialize и __unserialize,
 * поэтому их работу показываем на отдельном классе.
 */
class LegacySerializable
{
    public function __sleep()
    {
        echo __FUNCTION__ . PHP_EOL;
        return [];
    }

    public function __wakeup()
    {
        echo __FUNCTION__ . PHP_EOL;
    }
}
