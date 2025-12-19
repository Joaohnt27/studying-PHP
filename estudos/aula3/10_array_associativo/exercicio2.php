<?php
$pessoa = ["Nome" => "João Henrique", "Idade" => 21, "Hobbie" => "Futebol"];

if ($pessoa["Idade"] >= 18) {
    print_r($pessoa);
    echo"<br>";
    echo"Ele é maior de idade.";
} else {
    print_r($pessoa);
    echo"<br>";
    echo"Ele é menor de idade.";
}
?>