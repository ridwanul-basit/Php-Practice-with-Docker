<?php

$marks = 85;

if ($marks >= 80) {
    echo "A+";
} elseif ($marks >= 70) {
    echo "A";
} elseif ($marks >= 60) {
    echo "A-";
} else {
    echo "Below A-";
}

echo "\n";

$age = 25;
$hasNID = true;

if ($age >= 18) {

    if ($hasNID == true) {
        echo "You can register";
    } else {
        echo "NID required";
    }

} else {
    echo "You are too young";
}


?>