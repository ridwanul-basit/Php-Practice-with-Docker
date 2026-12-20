<?php

$student = [
    "name" => "Basit",
    "age" => 27,
    "city" => "Dhaka",
    "department" => "CSE"
];

print_r($student);

echo $student["name"];

echo "\n";

$student["age"] = 28;   // Update value at key "age"
echo $student["age"];

echo "\n";

$student["university"] = "BUET";   // Add new key-value pair
echo $student["university"];

echo "\n";

print_r($student);
echo "\n";

unset($student["city"]);   // Remove key-value pair with key "city"
print_r($student);

?>