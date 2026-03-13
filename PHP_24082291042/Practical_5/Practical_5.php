<?php


echo "Write a PHP script using a for loop to generate number patterns or multiplication tables.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

$num = 5;  

echo "Multiplication Table of $num <br><br>";

for ($i = 1; $i <= 10; $i++) {
    echo "$num x $i = " . ($num * $i) . "<br>";
}


?>