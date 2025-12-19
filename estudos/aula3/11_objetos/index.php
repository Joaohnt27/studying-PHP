<?php

class Pessoa {
    function falar(){
        echo "Siuuu! <br>";
    }
}

$joao = new Pessoa();
$joao->nome = "João Henrique";
echo $joao->nome;
echo "<br>";

$joao->falar();
?>