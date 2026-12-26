<?php

namespace src;

use InvalidArgumentException;

class File {

    public function __construct(private $name, private $size){}

    public static function getTotalSize(array $files){
        $total = 0;
        
        foreach($files as $file){
        
            if(!$file instanceof self){
                throw new InvalidArgumentException("The elements in the array must be instance of File class.");
            }else{
                $total += $file->size;
            }
        }
        
        return $total;
    }

}