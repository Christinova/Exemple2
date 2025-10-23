<?php
$connexion = mysqli_connect("localhost", "root","", "donnees");

if (!$connexion) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

// Fonction pour afficher une table donnée
function afficherTable($connexion, $nomTable, $titre) {
    $resultat = mysqli_query($connexion, "SELECT * FROM $nomTable");

    if (!$resultat) {
        echo "<p>Impossible d’afficher la table : $nomTable</p>";
        return;
    }

    echo "<h2 style='color:#2c3e50;margin-top:30px;'>$titre</h2>";
    echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;width:80%;margin:auto;text-align:center;background:#f9f9f9;'>";

    // Définition manuelle des en-têtes selon la table
    if ($nomTable == "Tableau7") {
        echo "<tr><th>id</th><th>RUBIQUE</th><th>LFR 2024</th><th>LF 2025</th></tr>";
    }

    // Affichage des lignes
    while ($ligne = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        foreach ($ligne as $valeur) {
            if ($valeur === null || $valeur === "") {
                echo "<td>-</td>";
            } else {
                echo "<td>$valeur</td>";
            }
        }
        echo "</tr>";
    }

    echo "</table>";
}

// Liste des tables à afficher avec leurs titres
$tables = [
    "Tableau7" => "Dépenses de l’État"
];

echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><title>Affichage des Tableaux</title>
<style>
body { font-family: Arial; background: #eef2f3; text-align:center; }
h1 { color: #1a5276; }
table { margin-bottom: 40px; }
</style>
</head><body>";

echo "<h1>Tableaux économiques et financiers</h1>";

// Afficher chaque table
foreach ($tables as $nom => $titre) {
    afficherTable($connexion, $nom, $titre);
}
echo "<p>Source : LF2025, Tome I, OGT</p>";
echo "<br><a href='repartition1.html'><button>Retour à la repartition</button></a>";
echo "<a href='Liste_des_tableau.php' class='btn btn-outline-primary' type='submit'>Retour a la liste</a href='Recettes.php'>";

echo "</body></html>";

mysqli_close($connexion);
?>
