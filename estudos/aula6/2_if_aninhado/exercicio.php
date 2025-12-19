<?php

$a = 12;
$b = 70;
$c = "teste";

if (is_float($a) || is_int($b)) {
    $mult = $a * 2;

    if ($mult > 100) {
        echo "O número é maior que 100. $mult" . "<br>";
    } else {
        echo "O número é menor que 100. $mult" . "<br>";
    }
} else {
    echo "Não é um número. <br>";
}

if (is_float($b) || is_int($b)) {
    $mult = $b * 2;

    if ($mult > 100) {
        echo "O número é maior que 100. $mult" . "<br>";
    } else {
        echo "O número é menor que 100. $mult" . "<br>";
    }
} else {
    echo "Não é um número. <br>";
}

if (is_float($c) || is_int($c)) {
    $mult = $c * 2;

    if ($mult > 100) {
        echo "O número é maior que 100. $mult" . "<br>";
    } else {
        echo "O número é menor que 100. $mult" . "<br>";
    }
} else {
    echo "Não é um número. <br>";
}
?>