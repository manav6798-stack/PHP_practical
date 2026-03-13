<?php


echo "Write a PHP script to demonstrate basic string functions such as strlen(), substr(), trim(), and strpos().<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

$str = "  Hello PHP World  ";

echo "Original String: '" . $str . "'<br><br>";

// strlen()
echo "Length of string: " . strlen($str) . "<br>";

// trim()
$trimmed = trim($str);
echo "After trim(): '" . $trimmed . "'<br>";

// substr()
echo "Substring (0,5): " . substr($trimmed, 0, 5) . "<br>";

// strpos()
$position = strpos($trimmed, "PHP");
echo "Position of 'PHP': " . $position;

?>