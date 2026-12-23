
<?php

$name = "Basit";       // String
$age = 27;             // Integer
$price = 99.50;        // Float
$isDeveloper = true;   // Boolean
$skills = ["PHP", "JS", "React"]; // Array
$address = null;       // NULL

var_dump($name);
echo gettype($age) . "\n";
var_dump($price);
var_dump($isDeveloper);
var_dump($skills);
var_dump($address);
echo gettype($skills) . "\n";
?>
