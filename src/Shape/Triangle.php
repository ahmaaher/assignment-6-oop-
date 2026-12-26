<?php

namespace src\Shape;

require_once "Shape.php";

class Triangle extends Shape {
    
    public function __construct(
        private float $base,
        private float $height,
    ) {}

    public function calculateArea(): float
    {
        return 0.5 * $this->base * $this->height;
    }
}