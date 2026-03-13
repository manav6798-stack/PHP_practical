<?php


echo "Write a PHP script to demonstrate the use of constructor and destructor in PHP.
<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

class Person {
    public $name;

    
    public function __construct($name) {
        $this->name = $name;
        echo "Constructor called: Hello, $this->name!<br>";
    }

    
    public function greet() {
        echo "Nice to meet you, $this->name.<br>";
    }

    
    public function __destruct() {
        echo "Destructor called: Goodbye, $this->name!<br>";
    }
}


$person1 = new Person("Manav");
$person1->greet();

?>