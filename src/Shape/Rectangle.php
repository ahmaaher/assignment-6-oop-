<?php

namespace src\Shape;

require_once "Shape.php";

class Rectangle extends Shape
{
    public function __construct(
        private float $width,
        private float $height,
    ) {}

    public function calculateArea(): float
    {
        return $this->width * $this->height;
    }
}