<?php
$array = [];

for($i = 10; $i <= 20; $i++){
    array_push($array, $i);
}

print_r($array);
echo "<br>";

for($i = 0; $i < count($array); $i++) {
    if($array[$i] % 2 != 0){
        echo "Número ímpar: $array[$i] <br>";
    }
}
?>