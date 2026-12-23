<?php

class Student {
    private string $name;
    private int $age;

    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->setAge($age);
    }

    // Getter
    public function getName(): string {
        return $this->name;
    }

    // Setter
    public function setName(string $name): void {
        $this->name = $name;
    }

    public function getAge(): int {
        return $this->age;
    }

    public function setAge(int $age): void {
        if ($age > 0) {
            $this->age = $age;
        } else {
            throw new InvalidArgumentException("Invalid age");
        }
    }
}

$student = new Student("Rahim", 25);

echo $student->getName(); // Rahim

$student->setName("Karim");

echo $student->getName(); // Karim
echo $student->getAge();  // 25