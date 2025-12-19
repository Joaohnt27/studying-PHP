<?php
echo 5 / 2;
echo "<br>";

if (is_float(5/2)) {
    echo "É um float <br>";
}

echo 2 . 3;
echo "<br>";

 if (is_string(5 . 2)) {
    echo "É uma string <br>";
 }

 $nome = "João Henrique";
 $sobrenome = "Nazar Tavares";

 $nomeCompleto = $nome . " " . $sobrenome;

 echo $nomeCompleto;
 echo "<br>"
?>