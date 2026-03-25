<?php
$students = [
    ['id' => 'SV001', 'name' => 'Nguyen Van A', 'age' => 20, 'grade' => 8.5],
    ['id' => 'SV002', 'name' => 'Tran Thi B', 'age' => 19, 'grade' => 9.2],
    ['id' => 'SV003', 'name' => 'Le Van C', 'age' => 21, 'grade' => 4.5],
    ['id' => 'SV004', 'name' => 'Pham Thi D', 'age' => 20, 'grade' => 7.0],
]; 

echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Age</th><th>Grade</th></tr>";
foreach ($students as $s) {
    echo "<tr><td>{$s['id']}</td><td>{$s['name']}</td><td>{$s['age']}</td><td>{$s['grade']}</td></tr>"; 
}
echo "</table>";
?>