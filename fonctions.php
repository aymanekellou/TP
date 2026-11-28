<?php

function saluer($nom) {
    return "Bonjour " . $nom . " !";
}

function addition($a, $b) {
    return $a + $b;
}

function soustraction(float  $c ,float $f):float{
    return $c - $f ;
}

function estPair(float $nombre):bool {
    if ($nombre % 2 == 0)
        return true
        
        ;
}

function Multiplication(float $z , float $p):float{
    return $z * $p ;
}




echo saluer("Aya");
echo "<br>";
echo addition(5, 3);
echo"<br/>";
echo soustraction(120 , 20);
echo"<br/>";
echo estPair(6);
echo"<br/>";
echo Multiplication(6, 5);