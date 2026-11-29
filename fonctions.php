
<?php

                               

function additionner($a, $b) {
    return $a + $b;
}

function soustraire($a, $b) {
    return $a - $b;
}

function multiplier($a, $b) {
    return $a * $b;
}

function diviser($a, $b) {
    if ($b == 0) {
        return "Division impossible";
    }
    return $a / $b;
}



function estPair($n) {
    return $n % 2 == 0;
}

function estPositif($n) {
    return $n > 0;
}

function maximum($a, $b, $c) {
    $max = $a;

    if ($b > $max) {
        $max = $b;
    }

    if ($c > $max) {
        $max = $c;
    }

    return $max;
}

function estPremier($n) {
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i < $n; $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}


function calculerTTC($prix) {
    return $prix * 1.20;
}

function calculerRemise($prix, $remise) {
    return $prix - ($prix * $remise / 100);
}

function calculerFacture($prix, $quantite) {
    return calculerTTC($prix * $quantite);
}



function moyenne($a, $b, $c) {
    return ($a + $b + $c) / 3;
}

function aireCercle($r) {
    return 3.14 * $r * $r;
}

function perimetreCercle($r) {
    return 2 * 3.14 * $r;
}



function celsiusVersFahrenheit($c) {
    return ($c * 9 / 5) + 32;
}

function fahrenheitVersCelsius($f) {
    return ($f - 32) * 5 / 9;
}

function convertirDevise($montant, $taux) {
    return $montant * $taux;
}



function factorielle($n) {
    $resultat = 1;

    for ($i = 1; $i <= $n; $i++) {
        $resultat = $resultat * $i;
    }

    return $resultat;
}

function fibonacci($n) {
    $a = 0;
    $b = 1;

    for ($i = 0; $i < $n; $i++) {
        echo $a . " ";
        $c = $a + $b;
        $a = $b;
        $b = $c;
    }
}

function pgcd($a, $b) {
    while ($b != 0) {
        $reste = $a % $b;
        $a = $b;
        $b = $reste;
    }

    return $a;
}

function puissance($x, $n) {
    $resultat = 1;

    for ($i = 1; $i <= $n; $i++) {
        $resultat = $resultat * $x;
    }

    return $resultat;
}



echo "Addition : " . additionner(12, 8) . PHP_EOL;
echo "Soustraction : " . soustraire(12, 8) . PHP_EOL;
echo "Multiplication : " . multiplier(12, 8) . PHP_EOL;
echo "Division : " . diviser(10, 2) . PHP_EOL;
echo "7 est pair ? " . (estPair(7) ? "Oui" : "Non") . PHP_EOL;
echo "5 est positif ? " . (estPositif(5) ? "Oui" : "Non") . PHP_EOL;
echo "Maximum : " . maximum(10, 25, 15) . PHP_EOL;
echo "17 est premier ? " . (estPremier(17) ? "Oui" : "Non") . PHP_EOL;
echo "Prix TTC : " . calculerTTC(100) . PHP_EOL;
echo "Remise : " . calculerRemise(100, 10) . PHP_EOL;
echo "Facture : " . calculerFacture(100, 10) . PHP_EOL;
echo "Moyenne : " . moyenne(12, 15, 18) . PHP_EOL;
echo "Aire cercle : " . aireCercle(5) . PHP_EOL;
echo "Perimetre : " . perimetreCercle(5) . PHP_EOL;
echo "25 Celsius = " . celsiusVersFahrenheit(25) . PHP_EOL;
echo "77 Fahrenheit = " . fahrenheitVersCelsius(77) . PHP_EOL;
echo "100 MAD = " . convertirDevise(100, 0.092) . " EUR" . PHP_EOL;
echo "Factorielle : " . factorielle(5) . PHP_EOL;
echo "Fibonacci : ";
fibonacci(8);
echo PHP_EOL;
echo "PGCD : " . pgcd(48, 18) . PHP_EOL;
echo "Puissance : " . puissance(2, 3) . PHP_EOL;

