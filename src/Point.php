<?php

namespace App;

class Point
{
    public $x;
    public $y;

    public function __construct($x = 0, $y = 0)
    {
        $this->x = $x;
        $this->y = $y;
    }

    /** Перенос точки по оси X */
    public function moveX($dx)
    {
        $this->x += $dx;
        return $this;
    }

    /** Перенос точки по оси Y */
    public function moveY($dy)
    {
        $this->y += $dy;
        return $this;
    }

    /** Перенос точки на вектор: сдвиг по X и по Y на компоненты вектора */
    public function moveByVector(Vector $vector)
    {
        return $this->moveX($vector->x)->moveY($vector->y);
    }

    public function __toString()
    {
        return '(' . $this->x . '; ' . $this->y . ')';
    }
}
