<?php

function addNumbers() {
    $a = 10;
    $b = 20;

    echo $a + $b;
}

addNumbers();

echo "\n";

addNumbers();

function addNumbers1($a, $b) {
    echo $a + $b;
}

addNumbers1(10, 20);

echo "\n";

addNumbers1(50, 30);

function studentInfo($name, $age, $city) {

    echo "Name: " . $name . "\n";
    echo "Age: " . $age . "\n";
    echo "City: " . $city . "\n";

}

studentInfo("Basit", 27, "Dhaka");

echo "\n";
function welcome($name = "Guest") {
    echo "Welcome " . $name;
}

welcome("Basit");

echo "\n";

welcome();

function calculate($a, $b) {
    return $a + $b;
}

$total = calculate(10, 20);

$finalTotal = $total * 2;

echo $finalTotal;
echo "\n";

?>