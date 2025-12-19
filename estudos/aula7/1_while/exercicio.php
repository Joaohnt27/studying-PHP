<?php
$array = [10, 9, 8, "Siuu", 6, 5, "Quatro", 3, 2, "Uno!"];

$x = count($array);
$y = 0;

while ($y < $x){
    if (is_string($array[$y])){
        echo $array[$y]. "<br>";
    }
    $y++;
}
?>
