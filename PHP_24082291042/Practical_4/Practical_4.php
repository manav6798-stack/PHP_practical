<?php


echo "Write a PHP script using switch-case to implement a simple menu-driven or calculator system.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

$num1 = 10;
$num2 = 5;
$choice = 1; 

switch ($choice) {
    case 1:
        echo "Addition: " . ($num1 + $num2);
        echo "<br>";

    case 2:
        echo "Subtraction: " . ($num1 - $num2);
        echo "<br>";

    case 3:
        echo "Multiplication: " . ($num1 * $num2);
        echo "<br>";

    case 4:
        if ($num2 != 0) {
            echo "Division: " . ($num1 / $num2);
        } else {
            echo "Cannot divide by zero";
        }
        break;

    default:
        echo "Invalid Choice";
}

?>