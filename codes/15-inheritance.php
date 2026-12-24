<?php

class Employee
{
    protected string $name;
    protected float $salary;

    public function __construct(string $name, float $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
    }

    public function getDetails(): void
    {
        echo "Name: $this->name\n";
        echo "Salary: $this->salary\n";
    }

    public function work(): void
    {
        echo "Employee is working.\n";
    }
}

// Child class
class Developer extends Employee
{
    public function code(): void
    {
        echo "$this->name is writing code.\n";
    }
}

// Child class
class Manager extends Employee
{
    public function manage(): void
    {
        echo "$this->name is managing the team.\n";
    }
}

$developer = new Developer("Rahim", 50000);
$manager = new Manager("Karim", 80000);

$developer->getDetails();
$developer->work();
$developer->code();

echo "\n";

$manager->getDetails();
$manager->work();
$manager->manage();