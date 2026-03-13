<?php


echo "Write a PHP script to demonstrate encapsulation using private data members and public getter and setter methods.
<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

class Person {
    
    private $name;
    private $age;

    public function setName($name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }

    public function setAge($age) {
        if($age > 0) { 
            $this->age = $age;
        } else {
            echo "Invalid age.";
        }
    }

    public function getAge() {
        return $this->age;
    }
}

$person = new Person();
$person->setName("Manav");
$person->setAge(20);

echo "Name: " . $person->getName() . "<br>";
echo "Age: " . $person->getAge() . "<br>";
?>