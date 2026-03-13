<?php


echo "Write a PHP script to demonstrate the concept of class and object in PHP.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

class Car {
    
    public $brand;
    public $color;

    
    public function __construct($brand, $color) {
        $this->brand = $brand;
        $this->color = $color;
    }

    
    public function displayInfo() {
        return "This car is a " . $this->color . " " . $this->brand . ".";
    }
}


$car1 = new Car("Toyota", "Red");
$car2 = new Car("Honda", "Blue");


echo $car1->displayInfo() . "<br>";
echo $car2->displayInfo() . "<br>";

?>