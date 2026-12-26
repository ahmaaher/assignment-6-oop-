<?php

namespace src\Library;

require_once "LibraryItem.php";

class Book extends LibraryItem{

    public function __construct(
        private $id,
        private $title,
        private $year,
        private $author,
        private $pages,
    ){
        parent::__construct($id, $title, $year);
    }

    public function getInfo(): string {
        return parent::getInfo() . " || Author: $this->author || Pages: $this->pages";
    }

}
