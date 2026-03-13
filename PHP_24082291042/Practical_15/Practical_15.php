<?php


echo "Write a PHP script to demonstrate polymorphism using method overriding in PHP.

<br>";
echo "Name : Manav Chaudhari <br>";
echo "Enrollment Number : 24082291042 <br>";
echo "------------------------------------------<br>";

class Shape {
    public function area() {
        echo "Area of shape is unknown.\n";
    }
}


class Circle extends Shape {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    
    public function area() {
        $area = 3.14 * $this->radius * $this->radius;
        echo "Area of Circle: $area<br>";
    }
}


class Rectangle extends Shape {
    private $width;
    private $height;

    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }

    
    public function area() {
        $area = $this->width * $this->height;
        echo "Area of Rectangle: $area";
    }
}


$shapes = [
    new Circle(5),
    new Rectangle(4, 6)
];

foreach ($shapes as $shape) {
    $shape->area(); 
}       
?>