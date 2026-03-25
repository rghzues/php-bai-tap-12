<?php
function convertTemperature($celsius, $toFahrenheit) {
    if ($toFahrenheit) {
        
        return ($celsius * 9/5) + 32;
    } else {
        
        return $celsius + 273.15;
    }
}

// Minh họa hàm
echo "25°C = " . convertTemperature(25, true) . "°F<br>";
echo "25°C = " . convertTemperature(25, false) . " K";
?>