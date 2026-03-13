<?php


echo "Write a PHP script to demonstrate decision making in PHP using if–else and switch–case statements.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

$marks = 75;

if ($marks >= 90) {
    echo "Grade: A<br>";
} elseif ($marks >= 75) {
    echo "Grade: B<br>";
} else {
    echo "Grade: C<br>";
}


$day = 2;

switch ($day) {
    case 1:
        echo "Monday";
        break;
    case 2:
        echo "Tuesday";
        break;
    case 3:
        echo "Wednesday";
        break;
    default:
        echo "Invalid day";
}



?>