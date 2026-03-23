<?php

require_once "Cercle.php";
require_once "Triangle.php";

$cercle = new Cercle(5);
$triangle = new Triangle(10, 4);

echo "Aire du cercle : " . $cercle->calculerAire() . "<br>";
echo "Aire du triangle : " . $triangle->calculerAire();

?>