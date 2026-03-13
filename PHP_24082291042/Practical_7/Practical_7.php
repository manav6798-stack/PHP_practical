<?php


echo "Write a PHP script to demonstrate user-defined functions with parameters and return values.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

function addNumbers($a, $b) {
    $sum = $a + $b;
    return $sum;
}


function checkEvenOdd($num) {
    if ($num % 2 == 0) {
        return "Even";
    } else {
        return "Odd";
    }
}

$result = addNumbers(10, 5);
echo "Sum: " . $result . "<br>";

echo "Number 7 is: " . checkEvenOdd(7);

?>