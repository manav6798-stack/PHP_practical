<?php

session_start();

$_SESSION["username"] = "Manav";
$_SESSION["course"] = "BCA";

echo "Session variables created.<br>";

echo "Username: " . $_SESSION["username"] . "<br>";
echo "Course: " . $_SESSION["course"] . "<br>";

if(isset($_SESSION["username"])) {
    echo "Session 'username' exists.<br>";
} else {
    echo "Session 'username' does not exist.<br>";
}

$_SESSION["course"] = "BCA - Semester 4";
echo "Modified Course: " . $_SESSION["course"] . "<br>";

unset($_SESSION["username"]);
echo "Username session variable removed.<br>";

session_destroy();
echo "All sessions destroyed.";
?>