<?php

namespace src\Library;


class LibraryItem{

    public function __construct(
        private $id,
        private $title,
        private $year
    ){}

    public function getInfo() : string {
        return "ID: $this->id || Title: $this->title || Year: $this->year";
    }
}
