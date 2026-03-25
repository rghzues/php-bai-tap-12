<?php
class Employee {
    private $id, $name, $position, $baseSalary, $yearsOfExperience;

    public function __construct($id, $name, $position, $baseSalary, $yearsOfExperience) {
        $this->id = $id;
        $this->name = $name;
        $this->position = $position;
        $this->baseSalary = $baseSalary;
        $this->yearsOfExperience = $yearsOfExperience;
    }

   
    public function calculateActualSalary() {
        if ($this->yearsOfExperience > 5) {
            return $this->baseSalary * 1.2; // Thưởng 20%
        }
        return $this->baseSalary;
    }

   
    public function isManager() {
        $pos = strtolower($this->position);
        return ($pos == "manager" || $pos == "director");
    }

   
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getPosition() { return $this->position; }
}


$employees = [
    new Employee("E001", "Nguyen Van A", "Manager", 20000000, 6),
    new Employee("E002", "Tran Thi B", "Developer", 15000000, 3)
];

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Position</th><th>Actual Salary</th><th>Is Manager?</th></tr>";
foreach ($employees as $emp) {
    echo "<tr>
            <td>{$emp->getId()}</td>
            <td>{$emp->getName()}</td>
            <td>{$emp->getPosition()}</td>
            <td>" . number_format($emp->calculateActualSalary()) . " VND</td>
            <td>" . ($emp->isManager() ? "Yes" : "No") . "</td>
          </tr>";
}
echo "</table>";
?>