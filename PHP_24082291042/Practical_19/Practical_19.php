<?php

setcookie("username", "Manav", time()+3600); 
echo "Cookie created.<br>";

if(isset($_COOKIE["username"])) {
    echo "Username: " . $_COOKIE["username"] . "<br>";
}

if(isset($_COOKIE["username"])) {
    echo "Cookie 'username' exists.<br>";
} else {
    echo "Cookie does not exist.<br>";
}

setcookie("username", "Manav_Chaudhari", time()+3600);
echo "Cookie modified.<br>";

setcookie("username", "", time()-3600);
echo "Cookie deleted.";
?>