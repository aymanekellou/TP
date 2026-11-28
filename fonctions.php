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

function Maximan(float $a , float $b , float $c):float {

    $max = $a ;
    if($b >$a){
        $max=$b;
        }elseif($c>$b){
            $max=$c;
        }
        return $max ;
}

function maximumAvecMax(float $a, float $b, float $c): float
{
    return max($a, $b, $c);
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
echo"<br/>";
echo "le maximan est :".Maximan(6, 5 , 10);
echo"<br/>";
echo maximumAvecMax( 12 , 58 , 66);