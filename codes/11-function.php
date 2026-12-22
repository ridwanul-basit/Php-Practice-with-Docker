<?php

// Normal Function

function addNumbers() {
    $a = 10;
    $b = 20;                

    echo $a + $b;
}

addNumbers();

echo "\n";

addNumbers();

// Value Passing Function

function addNumbers1($a, $b) {
    echo $a + $b;
}

addNumbers1(10, 20);

echo "\n";

addNumbers1(50, 30);

// Student Information Function

function studentInfo($name, $age, $city) {

    echo "Name: " . $name . "\n";
    echo "Age: " . $age . "\n";
    echo "City: " . $city . "\n";

}

studentInfo("Basit", 27, "Dhaka");

echo "\n";

// Default Parameter Function

function welcome($name = "Guest") {
    echo "Welcome " . $name;
}

welcome("Basit");

echo "\n";

welcome();

// Return Value Function

function calculate($a, $b) {
    return $a + $b;
}

$total = calculate(10, 20);

$finalTotal = $total * 2;

echo $finalTotal;
echo "\n";

// Global Variable Function

$name = "Basit";

function myFunction1() {

    global $name;

    echo $name;
}

myFunction1();

// Global Function using $GLOBALS

$name11 = "Basit";

function myFunction2() {

    echo $GLOBALS["name11"];

}

myFunction2();

echo "\n";

// Static Variable Function

function counter() {

    static $count = 0;

    $count++;

    echo $count . "\n";
}

counter();
counter();
counter();

echo "\n";
?>
