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

addNumbers(10, 20);

echo "\n";

addNumbers1(50, 30);
?>