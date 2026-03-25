<?php
class Student {
    private $id, $name, $age, $grade; 

    public function __construct($id, $name, $age, $grade) {
        $this->id = $id; $this->name = $name;
        $this->age = $age; $this->grade = $grade; 
    }


    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getAge() { return $this->age; }
    public function getGrade() { return $this->grade; }

    public function getRank() { // [cite: 57]
        if ($this->grade >= 9.0) return "Excellent"; 
        if ($this->grade >= 7.0) return "Good";      
        if ($this->grade >= 5.0) return "Average";   
        return "Weak";                               
    }
}


$studentObjects = [
    new Student('SV001', 'Nguyen Van A', 20, 8.5),
    new Student('SV002', 'Tran Thi B', 19, 9.2)
];

echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Age</th><th>Grade</th><th>Rank</th></tr>";
foreach ($studentObjects as $st) {
    echo "<tr><td>{$st->getId()}</td><td>{$st->getName()}</td><td>{$st->getAge()}</td><td>{$st->getGrade()}</td><td>{$st->getRank()}</td></tr>"; 
}
echo "</table>";
?>