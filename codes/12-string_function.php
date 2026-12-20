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

?>