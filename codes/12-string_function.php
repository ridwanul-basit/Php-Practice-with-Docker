<?php

$name = "Hello Basit";

echo strlen($name);        // String length
echo "\n";

echo strtoupper($name);    // Uppercase
echo "\n";

echo strtolower($name);    // Lowercase
echo "\n";

echo str_replace("Basit", "Rahim", $name);
echo "\n";

echo trim("  Hello  ");    // Remove surrounding whitespace

// Number Functions

echo abs(-50);       // 50
echo "\n";

echo round(10.567);  // 11
echo "\n";

echo ceil(10.2);     // 11
echo "\n";

echo floor(10.9);    // 10
echo "\n";

echo max(10, 20, 30); // 30
echo "\n";

echo min(10, 20, 30); // 10

// Date Functions

echo date("Y-m-d");
echo "\n";

echo date("h:i:s A");
echo "\n";

echo time();
?>