<?php

class Calculator {
    public static function add($a, $b) {
        return $a + $b;
    }

    public static function subtract($a, $b) {
        return $a - $b;
    }
}

echo Calculator::add(10, 20);
echo "\n";
echo Calculator::subtract(50, 15);