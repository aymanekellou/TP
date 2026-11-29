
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

$moyenne = array_sum($stagiaire["notes"]) / count($stagiaire["notes"]);

echo "Moyenne : " . round($moyenne, 2) . "\n";

foreach ($stagiaire["notes"] as $matiere => $note) {
    echo $matiere . " : " . $note . "/20\n";
}
