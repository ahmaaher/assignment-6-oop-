<?php

namespace src;

require_once "ResizableInt.php";

use InvalidArgumentException;

class Square implements ResizableInt{

    public function __construct(private float $side){
        if($side <= 0){
            // echo "The side can't be less than or equal to zero.";
            // exit();
            throw new InvalidArgumentException("The side can't be less than or equal to zero.");
        }
    }

    public function resize(float $factor) : void {
        if(!($factor > 0)){
            // echo "The resize factor can't be less or equal to Zero.";
            // exit();
            throw new InvalidArgumentException("The resize factor can't be less or equal to Zero.");
        }else{
            $this->side *= $factor;
        }
    }

    public function getSide() : float {
        return $this->side;
    }
    
    public function getArea() : float {
        return $this->side ** 2;
    }

}