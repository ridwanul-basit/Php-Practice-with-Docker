
<?php

// ==========================================
// 1. count() - Count array elements
// ==========================================

echo "\n--- 1. count() ---\n";

$fruits = ["Apple", "Mango", "Banana", "Orange"];

echo count($fruits); // 4


// ==========================================
// 2. array_push() - Add elements at the end
// ==========================================

echo "\n\n--- 2. array_push() ---\n";

$fruits = ["Apple", "Mango"];

array_push($fruits, "Banana", "Orange");

print_r($fruits);


// ==========================================
// 3. array_pop() - Remove the last element
// ==========================================

echo "\n--- 3. array_pop() ---\n";

$fruits = ["Apple", "Mango", "Banana"];

$removed = array_pop($fruits);

echo "Removed: " . $removed . "\n";

print_r($fruits);


// ==========================================
// 4. array_unshift() - Add elements at beginning
// ==========================================

echo "\n--- 4. array_unshift() ---\n";

$fruits = ["Mango", "Banana"];

array_unshift($fruits, "Apple");

print_r($fruits);


// ==========================================
// 5. array_shift() - Remove first element
// ==========================================

echo "\n--- 5. array_shift() ---\n";

$fruits = ["Apple", "Mango", "Banana"];

$removed = array_shift($fruits);

echo "Removed: " . $removed . "\n";

print_r($fruits);


// ==========================================
// 6. array_merge() - Combine arrays
// ==========================================

echo "\n--- 6. array_merge() ---\n";

$first = ["Apple", "Mango"];
$second = ["Banana", "Orange"];

$result = array_merge($first, $second);

print_r($result);


// ==========================================
// 7. array_keys() - Get all array keys
// ==========================================

echo "\n--- 7. array_keys() ---\n";

$student = [
    "name" => "Basit",
    "age" => 27,
    "city" => "Dhaka"
];

print_r(array_keys($student));


// ==========================================
// 8. array_values() - Get all array values
// ==========================================

echo "\n--- 8. array_values() ---\n";

print_r(array_values($student));


// ==========================================
// 9. in_array() - Check if a value exists
// ==========================================

echo "\n--- 9. in_array() ---\n";

$fruits = ["Apple", "Mango", "Banana"];

if (in_array("Mango", $fruits)) {
    echo "Mango found!";
} else {
    echo "Mango not found!";
}


// ==========================================
// 10. array_search() - Find the key of a value
// ==========================================

echo "\n\n--- 10. array_search() ---\n";

$fruits = ["Apple", "Mango", "Banana"];

$key = array_search("Mango", $fruits);

echo "Mango index: " . $key;


// ==========================================
// 11. sort() - Sort ascending
// ==========================================

echo "\n\n--- 11. sort() ---\n";

$numbers = [50, 20, 80, 10, 40];

sort($numbers);

print_r($numbers);


// ==========================================
// 12. rsort() - Sort descending
// ==========================================

echo "\n--- 12. rsort() ---\n";

$numbers = [50, 20, 80, 10, 40];

rsort($numbers);

print_r($numbers);


// ==========================================
// 13. asort() - Sort associative array by value
// ==========================================

echo "\n--- 13. asort() ---\n";

$marks = [
    "Basit" => 85,
    "Rahim" => 70,
    "Karim" => 95
];

asort($marks);

print_r($marks);


// ==========================================
// 14. arsort() - Sort associative array by value descending
// ==========================================

echo "\n--- 14. arsort() ---\n";

$marks = [
    "Basit" => 85,
    "Rahim" => 70,
    "Karim" => 95
];

arsort($marks);

print_r($marks);


// ==========================================
// 15. ksort() - Sort associative array by key
// ==========================================

echo "\n--- 15. ksort() ---\n";

$student = [
    "city" => "Dhaka",
    "age" => 27,
    "name" => "Basit"
];

ksort($student);

print_r($student);


// ==========================================
// 16. krsort() - Sort associative array by key descending
// ==========================================

echo "\n--- 16. krsort() ---\n";

$student = [
    "city" => "Dhaka",
    "age" => 27,
    "name" => "Basit"
];

krsort($student);

print_r($student);


// ==========================================
// 17. array_filter() - Filter array elements
// ==========================================

echo "\n--- 17. array_filter() ---\n";

$numbers = [10, 60, 30, 80, 45, 90];

$result = array_filter($numbers, function ($number) {
    return $number > 50;
});

print_r($result);


// ==========================================
// 18. array_map() - Apply operation to each element
// ==========================================

echo "\n--- 18. array_map() ---\n";

$numbers = [10, 20, 30, 40];

$result = array_map(function ($number) {
    return $number * 2;
}, $numbers);

print_r($result);


// ==========================================
// 19. array_slice() - Get a portion of an array
// ==========================================

echo "\n--- 19. array_slice() ---\n";

$fruits = ["Apple", "Mango", "Banana", "Orange"];

$result = array_slice($fruits, 1, 2);

print_r($result);


// ==========================================
// 20. array_splice() - Remove or replace elements
// ==========================================

echo "\n--- 20. array_splice() ---\n";

$fruits = ["Apple", "Mango", "Banana", "Orange"];

array_splice($fruits, 1, 2);

print_r($fruits);


// ==========================================
// 21. array_unique() - Remove duplicate values
// ==========================================

echo "\n--- 21. array_unique() ---\n";

$numbers = [10, 20, 10, 30, 20, 40];

$result = array_unique($numbers);

print_r($result);


// ==========================================
// 22. array_reverse() - Reverse array order
// ==========================================

echo "\n--- 22. array_reverse() ---\n";

$numbers = [10, 20, 30, 40];

$result = array_reverse($numbers);

print_r($result);


// ==========================================
// 23. array_sum() - Calculate total
// ==========================================

echo "\n--- 23. array_sum() ---\n";

$numbers = [10, 20, 30, 40];

echo array_sum($numbers); // 100


// ==========================================
// 24. array_product() - Multiply all values
// ==========================================

echo "\n\n--- 24. array_product() ---\n";

$numbers = [2, 3, 4];

echo array_product($numbers); // 24


// ==========================================
// 25. array_reduce() - Reduce array to one value
// ==========================================

echo "\n\n--- 25. array_reduce() ---\n";

$numbers = [10, 20, 30, 40];

$total = array_reduce($numbers, function ($carry, $number) {
    return $carry + $number;
}, 0);

echo $total; // 100


// ==========================================
// 26. array_fill() - Fill array with values
// ==========================================

echo "\n\n--- 26. array_fill() ---\n";

$result = array_fill(0, 5, "PHP");

print_r($result);


// ==========================================
// 27. array_flip() - Exchange keys and values
// ==========================================

echo "\n--- 27. array_flip() ---\n";

$student = [
    "name" => "Basit",
    "city" => "Dhaka"
];

print_r(array_flip($student));


// ==========================================
// 28. array_chunk() - Split array into groups
// ==========================================

echo "\n--- 28. array_chunk() ---\n";

$numbers = [1, 2, 3, 4, 5, 6];

$result = array_chunk($numbers, 2);

print_r($result);


// ==========================================
// 29. array_column() - Extract a column from records
// ==========================================

echo "\n--- 29. array_column() ---\n";

$students = [
    ["id" => 1, "name" => "Basit"],
    ["id" => 2, "name" => "Rahim"],
    ["id" => 3, "name" => "Karim"]
];

$result = array_column($students, "name");

print_r($result);


// ==========================================
// 30. array_combine() - Create array from keys and values
// ==========================================

echo "\n--- 30. array_combine() ---\n";

$keys = ["name", "age", "city"];
$values = ["Basit", 27, "Dhaka"];

$result = array_combine($keys, $values);

print_r($result);


// ==========================================
// 31. array_key_exists() - Check whether a key exists
// ==========================================

echo "\n--- 31. array_key_exists() ---\n";

$student = [
    "name" => "Basit",
    "age" => 27
];

if (array_key_exists("age", $student)) {
    echo "Age key exists!";
}


// ==========================================
// 32. array_pad() - Add values to reach a size
// ==========================================

echo "\n\n--- 32. array_pad() ---\n";

$numbers = [10, 20, 30];

$result = array_pad($numbers, 5, 0);

print_r($result);


// ==========================================
// 33. array_walk() - Apply a callback to each element
// ==========================================

echo "\n--- 33. array_walk() ---\n";

$fruits = ["Apple", "Mango", "Banana"];

array_walk($fruits, function ($fruit, $key) {
    echo $key . " : " . $fruit . "\n";
});


// ==========================================
// 34. array_rand() - Select random array key
// ==========================================

echo "\n--- 34. array_rand() ---\n";

$fruits = ["Apple", "Mango", "Banana", "Orange"];

$randomKey = array_rand($fruits);

echo "Random fruit: " . $fruits[$randomKey];


// ==========================================
// 35. array_diff() - Find values in first array
// not present in second array
// ==========================================

echo "\n\n--- 35. array_diff() ---\n";

$first = ["Apple", "Mango", "Banana"];
$second = ["Mango", "Orange"];

$result = array_diff($first, $second);

print_r($result);


// ==========================================
// 36. array_intersect() - Find common values
// ==========================================

echo "\n--- 36. array_intersect() ---\n";

$first = ["Apple", "Mango", "Banana"];
$second = ["Mango", "Banana", "Orange"];

$result = array_intersect($first, $second);

print_r($result);


// ==========================================
// END
// ==========================================

echo "\n\nAll array function examples completed!\n";

