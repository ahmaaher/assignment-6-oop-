<?php

declare(strict_types=1);

use src\BankAccount;
use src\Square;
use src\Vehicle;
use src\Library\Book;
use src\File;
use src\Shape\Rectangle;
use src\Shape\Triangle;
use src\Validation;

require_once "src/Square.php";
require_once "src/Vehicle.php";
require_once "src/BankAccount.php";
require_once "src/Library/Book.php";
require_once "src/File.php";
require_once "src/Validation.php";
require_once "src/Shape/Triangle.php";
require_once "src/Shape/Rectangle.php";

// ====================== Square =================================

echo "<br>";

$square = new Square(3);

$square->resize(2);

echo $square->getSide();
echo $square->getArea();

// ====================== Vehicle =================================

$vehicle = new Vehicle("Mercedes", "G-class", 2024);

echo $vehicle->getDetails();

// ====================== BankAccount =================================

echo "<br>";

$bankAccount = new BankAccount(123456789012, 1000);

$bankAccount->deposit(200);
$bankAccount->withdraw(100);

echo $bankAccount->getBalance();


// ====================== Book =================================

echo "<br>";

$book = new Book(1, "The basics of bitcon and blockchain", 2022, "Don't remember", 400);

echo $book->getInfo();

// ====================== File =================================

echo "<br>";

$files = [
    new File('file1.jpg', 1000),
    new File('file2.jpg', 1000),
    new File('file3.jpg', 1000),
];

echo "Total size is " . File::getTotalSize($files);

// ====================== Validation =================================

echo "<br>";
var_dump(Validation::phone("+201231858679"));

// ====================== Validation =================================

echo "<br>";

$rectangle = new Rectangle(2, 3);
$triangle = new Triangle(3, 3);

echo $rectangle->calculateArea();
echo " || ";
echo $triangle->calculateArea();