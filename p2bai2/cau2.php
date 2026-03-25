<?php
$vietnamRivers = ["Sông Hồng", "Sông Mê Kông", "Sông Đà", "Sông Hương", "Sông Đồng Nai", "Sông Hàn"];

echo "<ul>";
$i = 0;
while ($i < count($vietnamRivers)) {
    echo "<li>" . $vietnamRivers[$i] . "</li>";
    $i++;
}
echo "</ul>";
?>