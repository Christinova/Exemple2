<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.
css" rel="stylesheet">

<body>
    <h1>Dépenses de fonctionnement des administrations publiques (hors solde)</h1>
    <h2>Tableau 9: Récapitulatif des dépenses de fonctionnement</h2>
    <?php
function afficherDepenses() {
    $connexion = mysqli_connect("localhost", "root", "", "donnees");

    if (!$connexion) {
        echo "Erreur de connexion à la base de données.";
        return;
    }

    $sql = "SELECT categorie, annee2024, annee2025, ecart FROM Tableau9";
    $resultat = mysqli_query($connexion, $sql);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse:collapse; text-align:center; font-family:Arial'>";
        echo "<tr style='background-color:#5AC6C6; color:white;'>
                <th>Catégorie</th>
                <th>2024</th>
                <th>2025</th>
                <th>Écart</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $style = ($ligne['categorie'] == 'TOTAL') ? "background-color:#C7E37F; font-weight:bold;" : "";
            echo "<tr style='$style'>
                    <td>{$ligne['categorie']}</td>
                    <td>{$ligne['annee2024']}</td>
                    <td>{$ligne['annee2025']}</td>
                    <td>{$ligne['ecart']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Aucune donnée trouvée.";
    }

    mysqli_close($connexion);
}
echo "<br><a href='repartition1.html'><button>Retour à la repartition</button></a>";

// Appel de la fonction
afficherDepenses();
?>

    <a href="Liste_des_tableau.php" class="btn btn-outline-primary" type="submit">Retour a la liste</a href="Recettes.php">


</body>
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle
.min.js"></script>

</html>

