<?php


echo "Write a PHP script to create associative arrays and apply sorting functions such as asort()and ksort().

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

$ages = array(
    "John" => 25,
    "Alice" => 30,
    "Bob" => 20,
    "Eve" => 28
);

echo "Original Array:<br>";
print_r($ages);
echo "<br><br>";


asort($ages);
echo "After asort() - sorted by values:<br>";
print_r($ages);
echo "<br><br>";


ksort($ages);
echo "After ksort() - sorted by keys:<br>";
print_r($ages);
echo "<br>";

?>