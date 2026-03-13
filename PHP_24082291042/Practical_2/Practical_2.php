<?php


echo "Write a PHP script to demonstrate the use of constants and arithmetic / logical operators in PHP.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

define("PI", 3.14);


$a = 10;
$b = 5;


echo "Addition: " . ($a + $b) . "<br>";
echo "Subtraction: " . ($a - $b) . "<br>";
echo "Multiplication: " . ($a * $b) . "<br>";
echo "Division: " . ($a / $b) . "<br>";
echo "Constant PI value: " . PI . "<br><br>";


$x = true;
$y = false;

echo "Logical AND (x && y): ";
var_dump($x && $y);

echo "<br>Logical OR (x || y): ";
var_dump($x || $y);

echo "<br>Logical NOT (!x): ";
var_dump(!$x);


?>