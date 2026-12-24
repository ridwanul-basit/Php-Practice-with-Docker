<?php

abstract class Employee
{
    private string $name;
    private float $salary;

    public function __construct(string $name, float $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    // Normal method
    public function getDetails(): void
    {
        echo "Name: " . $this->getName() . "\n";
        echo "Salary: " . $this->getSalary() . "\n";
    }

    // Abstract method
    abstract public function calculateBonus(): float;
}

// Child class 1
class Developer extends Employee
{
    public function calculateBonus(): float
    {
        return $this->getSalary() * 0.20;
    }
}

// Child class 2
class Manager extends Employee
{
    public function calculateBonus(): float
    {
        return $this->getSalary() * 0.30;
    }
}

// Child class 3
class HR extends Employee
{
    public function calculateBonus(): float
    {
        return $this->getSalary() * 0.15;
    }
}

// Create objects
$developer = new Developer("Rahim", 50000);
$manager = new Manager("Karim", 80000);
$hr = new HR("Sakib", 40000);

// Developer
$developer->getDetails();
echo "Bonus: " . $developer->calculateBonus() . "\n\n";

// Manager
$manager->getDetails();
echo "Bonus: " . $manager->calculateBonus() . "\n\n";

// HR
$hr->getDetails();
echo "Bonus: " . $hr->calculateBonus() . "\n";