<?php

require 'vendor/autoload.php';

use App\LegacySerializable;
use App\MagicClass;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

function step($text)
{
    echo PHP_EOL . '--- ' . $text . PHP_EOL;
}

step('new MagicClass(): создание объекта вызывает __construct');
$obj = new MagicClass();

step('$obj->anything(1, 2): вызов несуществующего метода - __call');
$obj->anything(1, 2);

step('MagicClass::anything(): вызов несуществующего статического метода - __callStatic');
MagicClass::anything();

step('$obj->prop: чтение недоступного свойства - __get');
$value = $obj->prop;

step('$obj->prop = 1: запись в недоступное свойство - __set');
$obj->prop = 1;

step('isset($obj->prop): проверка недоступного свойства - __isset');
$exists = isset($obj->prop);

step('unset($obj->prop): удаление недоступного свойства - __unset');
unset($obj->prop);

step('echo $obj: объект используется как строка - __toString (имя возвращается строкой)');
echo $obj . PHP_EOL;

step('$obj(): объект вызывается как функция - __invoke');
$obj();

step('clone $obj: копирование объекта - __clone');
$copy = clone $obj;

step('var_dump($obj): вывод для отладки - __debugInfo');
var_dump($obj);

step('serialize($obj): в PHP 7.4+ вызывается __serialize, он приоритетнее __sleep');
$data = serialize($obj);
echo $data . PHP_EOL;

step('unserialize($data): вызывается __unserialize, он приоритетнее __wakeup');
$restored = unserialize($data);

step('serialize/unserialize класса LegacySerializable: здесь работают __sleep и __wakeup');
$legacy = new LegacySerializable();
$legacyData = serialize($legacy);
$legacyRestored = unserialize($legacyData);

step('var_export($obj) и eval: восстановление объекта из кода - __set_state (new static() внутри вызывает ещё и __construct)');
$code = var_export($obj, true);
echo $code . PHP_EOL;
$exported = eval('return ' . $code . ';');

step('unset(...): уничтожение объектов - __destruct (по разу на каждый объект MagicClass)');
unset($obj, $copy, $restored, $exported);
