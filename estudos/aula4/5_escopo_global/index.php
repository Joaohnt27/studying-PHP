<?php
    $teste = "Oi ";

    echo "$teste";

    if (5 > 2) {
        $teste = "Bão";

        echo "$teste if <br>";
    }

    echo "$teste global 2 <br>";

    function funcao() {
        $teste = "Joaozinho";

        echo "$teste local <br>";
    }

    funcao();

    function testandoGlobal() {
        global $teste;
        echo "$teste global função <br>";
    }

    testandoGlobal();
?>