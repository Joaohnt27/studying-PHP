<?php
$x = 0;
$y = 0;
$z = 10;

while($x < 10) {
    echo $x . "<br>";
    $x++;
}

echo "Continuando o código... <br>";

while($y < 10) {
    echo $y . "<br>";
    $y = $y + 2;
}

echo "Continuando o código 2... <br>";

while ($z > 0) {
    echo $z . "<br>";
    $z--;
}

echo "Imprimindo somente os ímpares: <br>";

$a = 10;
while ($a > 0) {
    if ($a % 2 != 0) {
        echo $a . "<br>";
    }
}
?>