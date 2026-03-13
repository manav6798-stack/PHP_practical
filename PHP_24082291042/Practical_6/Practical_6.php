<?php


echo "Write a PHP script to demonstrate the use of while, do-while and foreach loops.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

echo "While Loop:<br>";
$i = 1;
while ($i <= 5) {
    echo $i . " ";
    $i++;
}

echo "<br><br>";


echo "Do-While Loop:<br>";
$j = 1;
do {
    echo $j . " ";
    $j++;
} while ($j <= 5);

echo "<br><br>";


echo "Foreach Loop:<br>";
$colors = array("Red", "Green", "Blue");

foreach ($colors as $color) {
    echo $color . " ";
}

?>