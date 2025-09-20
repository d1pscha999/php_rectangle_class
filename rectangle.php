<?php

class rectangle {
    private $width;
    private $height;

    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea() {
        return $this->width * $this->height;
    }

    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
}

$rect = new rectangle(4, 5);
echo "Area: " . $rect->getArea() . "\n";
echo "Perimeter: " . $rect->getPerimeter() . "\n";

?>
