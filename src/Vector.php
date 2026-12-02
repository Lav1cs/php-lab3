<?php

namespace App;

class Vector
{
    /** Допустимая погрешность при сравнении дробных чисел с нулём */
    const EPSILON = 1e-9;

    public $x;
    public $y;

    public function __construct($x = 0, $y = 0)
    {
        $this->x = $x;
        $this->y = $y;
    }

    /** Длина вектора: sqrt(x^2 + y^2) */
    public function length()
    {
        return sqrt($this->x * $this->x + $this->y * $this->y);
    }

    /** Вектор нулевой, если обе компоненты равны нулю */
    public function isZero()
    {
        return abs($this->x) < self::EPSILON && abs($this->y) < self::EPSILON;
    }

    /** Векторы перпендикулярны, если их скалярное произведение равно нулю */
    public function isPerpendicular(Vector $other)
    {
        $dot = $this->x * $other->x + $this->y * $other->y;
        return abs($dot) < self::EPSILON;
    }

    public function __toString()
    {
        return '(' . $this->x . '; ' . $this->y . ')';
    }
}
