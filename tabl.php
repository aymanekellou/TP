
<?php



echo "=== ETAPE 1 ===\n";

$stagiaire = [
    "nom" => "Alami",
    "prenom" => "Sara",
    "age" => 21,
    "filiere" => "Developpement digital",
    "notes" => [
        "php" => 16,
        "js" => 14,
        "sql" => 15
    ]
];

echo $stagiaire["prenom"] . " " . strtoupper($stagiaire["nom"]) . "\n";
echo "Age : " . $stagiaire["age"] . "\n";

$stagiaire["ville"] = "Casablanca";
$stagiaire["age"] = 22;

echo "Email : " . ($stagiaire["email"] ?? "Non renseigne") . "\n";

$stagiaire["telephone"] = null;

var_dump(isset($stagiaire["telephone"]));
var_dump(array_key_exists("telephone", $stagiaire));

unset($stagiaire["ville"]);

echo "Note PHP : " . $stagiaire["notes"]["php"] . "\n";

$total = 0;

foreach ($stagiaire["notes"] as $note) {
    $total += $note;
}

$moyenne = $total / count($stagiaire["notes"]);

echo "Moyenne : " . $moyenne . "\n";

foreach ($stagiaire["notes"] as $matiere => $note) {
    echo "$matiere : $note/20\n";
}



echo "\n=== ETAPE 2 ===\n";

$panier = [
    "Clavier" => 250,
    "Souris" => 90,
    "Ecran" => 1400,
    "Casque" => 320
];

$total = 0;

foreach ($panier as $prix) {
    $total += $prix;
}

echo "Total : $total MAD\n";
echo "Nombre : " . count($panier) . "\n";

$plusCher = 0;
$moinsCher = 999999;
$nomPlusCher = "";
$nomMoinsCher = "";

foreach ($panier as $produit => $prix) {
    if ($prix > $plusCher) {
        $plusCher = $prix;
        $nomPlusCher = $produit;
    }

    if ($prix < $moinsCher) {
        $moinsCher = $prix;
        $nomMoinsCher = $produit;
    }
}

echo "Plus cher : $nomPlusCher ($plusCher MAD)\n";
echo "Moins cher : $nomMoinsCher ($moinsCher MAD)\n";

echo "Prix apres remise :\n";

foreach ($panier as $produit => $prix) {
    $nouveauPrix = $prix - ($prix * 10 / 100);
    echo "$produit : $nouveauPrix MAD\n";
}

echo "Articles chers :\n";

foreach ($panier as $produit => $prix) {
    if ($prix > 200) {
        echo "$produit : $prix MAD\n";
    }
}

$parNom = $panier;
ksort($parNom);
print_r($parNom);

$croissant = $panier;
asort($croissant);
print_r($croissant);

$decroissant = $panier;
arsort($decroissant);
print_r($decroissant);

$quantites = [
    "Clavier" => 1,
    "Souris" => 1,
    "Ecran" => 1,
    "Casque" => 1
];

if (!isset($panier["Webcam"])) {
    $panier["Webcam"] = 180;
    $quantites["Webcam"] = 1;
}

foreach ($panier as $produit => $prix) {
    echo "$produit : $prix MAD\n";
}




echo "\n=== ETAPE 3 ===\n";

$stagiaires = [
    [
        "nom" => "Alami",
        "filiere" => "Developpement",
        "notes" => [16, 14, 15]
    ],
    [
        "nom" => "Benani",
        "filiere" => "Infrastructure",
        "notes" => [11, 13, 12]
    ],
    [
        "nom" => "Chraibi",
        "filiere" => "Developpement",
        "notes" => [18, 17, 19]
    ],
    [
        "nom" => "Daoudi",
        "filiere" => "Infrastructure",
        "notes" => [9, 10, 8]
    ]
];

foreach ($stagiaires as $i => $s) {
    $total = 0;

    foreach ($s["notes"] as $note) {
        $total += $note;
    }

    $stagiaires[$i]["moyenne"] = $total / count($s["notes"]);
}

foreach ($stagiaires as $s) {
    echo $s["nom"] . " : " . $s["moyenne"] . "\n";
}

for ($i = 0; $i < count($stagiaires); $i++) {
    for ($j = $i + 1; $j < count($stagiaires); $j++) {
        if ($stagiaires[$j]["moyenne"] > $stagiaires[$i]["moyenne"]) {
            $temp = $stagiaires[$i];
            $stagiaires[$i] = $stagiaires[$j];
            $stagiaires[$j] = $temp;
        }
    }
}

echo "Classement :\n";

foreach ($stagiaires as $i => $s) {
    echo ($i + 1) . ". " . $s["nom"] . " : " . $s["moyenne"] . "\n";
}

echo "Meilleur : " . $stagiaires[0]["nom"] . "\n";

$total = 0;

foreach ($stagiaires as $s) {
    $total += $s["moyenne"];
}

echo "Moyenne generale : " . ($total / count($stagiaires)) . "\n";


echo "Stagiaires admis :\n";

foreach ($stagiaires as $s) {
    if ($s["moyenne"] >= 10) {
        echo $s["nom"] . "\n";
    }
}


foreach ($stagiaires as $s) {
    echo $s["nom"] . " - " . $s["filiere"] . "\n";
}


function mention($moyenne) {
    if ($moyenne < 10) {
        return "Ajourné";
    } elseif ($moyenne < 14) {
        return "Passable";
    } elseif ($moyenne < 16) {
        return "Assez bien";
    } else {
        return "Bien";
    }
}

foreach ($stagiaires as $s) {
    echo $s["nom"] . " : " . mention($s["moyenne"]) . "\n";
}




echo "\n=== ETAPE 4 ===\n";

$stock = [
    "P001" => [
        "designation" => "Clavier",
        "prix" => 250,
        "quantite" => 12
    ],
    "P002" => [
        "designation" => "Souris",
        "prix" => 90,
        "quantite" => 40
    ],
    "P003" => [
        "designation" => "Ecran",
        "prix" => 1400,
        "quantite" => 5
    ]
];

function ajouterProduit(&$stock, $ref, $nom, $prix, $qte) {
    if (isset($stock[$ref]) || $prix < 0 || $qte < 0) {
        return false;
    }

    $stock[$ref] = [
        "designation" => $nom,
        "prix" => $prix,
        "quantite" => $qte
    ];

    return true;
}

function retirerStock(&$stock, $ref, $qte) {
    if (!isset($stock[$ref])) {
        return false;
    }

    if ($qte <= 0 || $stock[$ref]["quantite"] < $qte) {
        return false;
    }

    $stock[$ref]["quantite"] -= $qte;

    return true;
}

function valeurTotale($stock) {
    $total = 0;

    foreach ($stock as $p) {
        $total += $p["prix"] * $p["quantite"];
    }

    return $total;
}

function produitsEnRupture($stock) {
    foreach ($stock as $ref => $p) {
        if ($p["quantite"] < 10) {
            echo $p["designation"] . "\n";
        }
    }
}

function afficherStock($stock) {
    foreach ($stock as $ref => $p) {
        echo $ref . " - " .
             $p["designation"] . " - " .
             $p["prix"] . " MAD - " .
             $p["quantite"] . " unites\n";
    }
}

echo "Ajout produit : ";
var_dump(ajouterProduit($stock, "P004", "Webcam", 350, 15));

echo "Ajout doublon : ";
var_dump(ajouterProduit($stock, "P001", "Clavier", 250, 5));

echo "Retrait de 3 claviers : ";
var_dump(retirerStock($stock, "P001", 3));

echo "Retrait de 100 ecrans : ";
var_dump(retirerStock($stock, "P003", 100));

echo "Valeur totale : " . valeurTotale($stock) . " MAD\n";

echo "Produits en rupture :\n";
produitsEnRupture($stock);

echo "Stock final :\n";
afficherStock($stock);

