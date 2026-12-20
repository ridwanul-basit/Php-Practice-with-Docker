<?php

$students = ["Basit", "Rahim", "Karim", "Hasan"];

echo $students[0];
echo "\n";

$students[1] = "Rahimullah";   // Update value at index 1
echo $students[1];

$students[] = "Salim";   // Add new value at the end of the array
echo "\n";
echo $students[4];

unset($students[4]);   // Remove value at index 4

print_r($students);

echo "\n";
echo count($students);   // Count the number of elements in the array

?>