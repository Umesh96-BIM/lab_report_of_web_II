<?php
interface Drawable {
    public function draw();
}

abstract class Shape {
    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }
    abstract public function area();           // must be implemented by child classes
    abstract public function perimeter();

    public function describe() {               // normal (concrete) method
        echo "<b>{$this->name}</b><br>";
        echo "Area: " . round($this->area(), 2) . "<br>";
        echo "Perimeter: " . round($this->perimeter(), 2) . "<br>";
    }
}

class Circle extends Shape implements Drawable {
    private $radius;
    public function __construct($radius) {
        parent::__construct("Circle");
        $this->radius = $radius;
    }
    public function area()      { return M_PI * $this->radius ** 2; }
    public function perimeter() { return 2 * M_PI * $this->radius; }
    public function draw()      { echo "Drawing a circle with radius {$this->radius}<br>"; }
}

class Rectangle extends Shape implements Drawable {
    private $length, $width;
    public function __construct($length, $width) {
        parent::__construct("Rectangle");
        $this->length = $length;
        $this->width = $width;
    }
    public function area()      { return $this->length * $this->width; }
    public function perimeter() { return 2 * ($this->length + $this->width); }
    public function draw()      { echo "Drawing a rectangle {$this->length} x {$this->width}<br>"; }
}

echo "<h3>Abstract Class and Interface</h3>";

// $s = new Shape("x");  // Error: cannot instantiate an abstract class

$shapes = [new Circle(5), new Rectangle(4, 6)];
foreach ($shapes as $shape) {
    $shape->describe();
    $shape->draw();
    echo "Is Drawable? " . ($shape instanceof Drawable ? "Yes" : "No") . "<br><br>";
}
?>