<?php

class Student {
    public $name;
    public $age;
    public $department;

    public function __construct($name, $age, $department) {
        $this->name = $name;
        $this->age = $age;
        $this->department = $department;
    }
}

$student1 = new Student("Rahim", 25, "CSE");
$student2 = new Student("Karim", 24, "EEE");

echo $student1->name;
echo "\n";
echo $student2->name;

?>