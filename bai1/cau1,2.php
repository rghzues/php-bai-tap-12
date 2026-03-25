<?php
function calculateCircleArea($radius) {
    return M_PI * pow($radius, 2); 
}

$r = 7.5;
$area = calculateCircleArea($r);
echo "The area of the circle with radius $r is: " . $area; 
?>