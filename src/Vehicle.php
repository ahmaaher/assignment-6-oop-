<?php

namespace src;

use InvalidArgumentException;

class Vehicle {

    public function __construct(
        private string $brand,
        private string $model,
        private int $year
    ){
        if($year < 1886 || !is_int($year)){
            // echo 'The year of the car should be 1886 or more.';
            // exit();
            throw new InvalidArgumentException('The year of the car should be 1886 or more.');
        }
    }

    public function getDetails() : string {
        $details = [
            "brand" => $this->brand,
            "model" => $this->model,
            "year" => $this->year
        ];

        return json_encode($details);
    }

}