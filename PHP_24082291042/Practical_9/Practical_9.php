<?php


echo "Write a PHP script to create and display indexed arrays and perform basic array operations.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

$fruits = array("Apple", "Banana", "Orange", "Mango");


echo "Fruits Array:<br>";
print_r($fruits);
echo "<br><br>";


echo "First fruit: " . $fruits[0] . "<br>";
echo "Third fruit: " . $fruits[2] . "<br><br>";


$fruits[] = "Grapes";
echo "After adding Grapes:<br>";
print_r($fruits);
echo "<br><br>";

echo "Number of fruits: " . count($fruits) . "<br>";

unset($fruits[1]); 
echo "After removing second fruit:<br>";
print_r($fruits);
echo "<br><br>";

echo "Looping through fruits:<br>";
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}

?>