<?php


echo "Write a PHP script to demonstrate multiple inheritance using traits.<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

trait Logger {
    public function log($message) {
        echo "[LOG]: $message\n";
    }
}


trait Notifier {
    public function notify($user) {
        echo "Notification sent to $user\n";
    }
}


class User {
    use Logger, Notifier;

    public $name;

    public function __construct($name) {
        $this->name = $name;
    }
}


$user = new User("Manav");
$user->log("User created");       
$user->notify($user->name);       
?>