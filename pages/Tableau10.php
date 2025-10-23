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
    <h1>Répartition des dépenses selon leur rattachement administratif</h1>
    <h2>Tableau 10: Répartition du budget par rattachement administratif</h2>
<?php
function afficherTableau10() {
    $connexion = mysqli_connect("localhost", "root", "", "donnees");

    if (!$connexion) {
        echo "Erreur de connexion à la base de données.";
        return;
    }

    $sql = "SELECT institution_ministère, lfr_2024, lf_2025 FROM Tableau10";
    $resultat = mysqli_query($connexion, $sql);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse:collapse; text-align:center; font-family:Arial'>";
        echo "<tr style='background-color:#5AC6C6; color:white;'>
                <th>INSTITUTIONS / MINISTÈRES</th>
                <th>LFR 2024</th>
                <th>LF 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                    <td>{$ligne['institution_ministère']}</td>
                    <td>{$ligne['lfr_2024']}</td>
                    <td>{$ligne['lf_2025']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Aucune donnée trouvée.";
    }

    mysqli_close($connexion);
}

function afficherTableau10_2() {
    // Connexion à la base de données
    $connexion = mysqli_connect("localhost", "root", "", "donnees");

    if (!$connexion) {
        echo "Erreur de connexion à la base de données.";
        return;
    }

    // Requête SQL
    $sql = "SELECT institution_ministère, lfr_2024, lf_2025 FROM Tableau10_2";
    $resultat = mysqli_query($connexion, $sql);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse:collapse; text-align:center; font-family:Arial'>";
        echo "<tr style='background-color:#5AC6C6; color:white;'>
                <th>INSTITUTIONS / MINISTÈRES</th>
                <th>LFR 2024</th>
                <th>LF 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $style = ($ligne['institution_ministère'] == 'Total Institutions et Ministères' || 
                     $ligne['institution_ministère'] == 'Total Organes Constitutionnels' || 
                     $ligne['institution_ministère'] == 'Total Hors Operations d ordre') ? 
                     "background-color:#C7E37F; font-weight:bold;" : "";
            
            echo "<tr style='$style'>
                    <td>{$ligne['institution_ministère']}</td>
                    <td>{$ligne['lfr_2024']}</td>
                    <td>{$ligne['lf_2025']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Aucune donnée trouvée.";
    }

    mysqli_close($connexion);
}

// Appel des fonctions côte à côte
echo "<div style='display: flex; gap: 20px;'>";
echo "<div>";
afficherTableau10();
echo "</div>";
echo "<div>";
afficherTableau10_2();
echo "</div>";
echo "</div>";
echo "<br><a href='repartition1.html'><button>Retour à la page Dépenses</button></a>";

?>
    <a href="Liste_des_tableau.php" class="btn btn-outline-primary" type="submit">Retour a la liste</a href="Recettes.php">

</body>
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle
.min.js"></script>

</html>
