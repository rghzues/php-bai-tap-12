<?php
$exchangeRates = [
    'USD_VND' => 24500,
    'EUR_VND' => 26800,
    'JPY_VND' => 165,
    'GBP_VND' => 31200
];

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr style='background: #eee;'><th>Currency Pair</th><th>New Exchange Rate (3.5% Increase)</th></tr>";

foreach ($exchangeRates as $pair => $rate) {
    $newRate = $rate * 1.035; 
    echo "<tr>
            <td>$pair</td>
            <td>" . number_format($newRate, 2) . "</td>
          </tr>";
}
echo "</table>";
?>