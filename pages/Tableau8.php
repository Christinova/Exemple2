<?php
function afficherTableauxCoteACote() {
    // Connexion à la base de données
    $connexion = mysqli_connect("localhost", "root", "", "donnees");

    if (!$connexion) {
        echo "Erreur de connexion à la base de données.";
        return;
    }

    echo "<div style='display: flex; gap: 20px;'>";
    
    // Tableau8
    $sql1 = "SELECT libelle, lfr_2024, lf_2025, ecart FROM Tableau8";
    $resultat1 = mysqli_query($connexion, $sql1);

    if (mysqli_num_rows($resultat1) > 0) {
        echo "<div>";
        echo "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse:collapse; text-align:center; font-family:Arial'>";
        echo "<tr style='background-color:#5AC6C6; color:white;'>
                <th>LIBELLES</th>
                <th>LFR 2024</th>
                <th>LF 2025</th>
                <th>Écart</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat1)) {
            echo "<tr>
                    <td>{$ligne['libelle']}</td>
                    <td>{$ligne['lfr_2024']}</td>
                    <td>{$ligne['lf_2025']}</td>
                    <td>{$ligne['ecart']}</td>
                  </tr>";
        }
        echo "</table>";
        echo "</div>";
    }

    // Tableau8_2
    $sql2 = "SELECT poste_budgetaire, montant_2025 FROM Tableau8_2";
    $resultat2 = mysqli_query($connexion, $sql2);

    if (mysqli_num_rows($resultat2) > 0) {
        echo "<div>";
        echo "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse:collapse; text-align:center; font-family:Arial'>";
        echo "<tr style='background-color:#5AC6C6; color:white;'>
                <th>POSTES BUDGÉTAIRES AUTORISÉES POUR 2025</th>
                <th>Montant</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat2)) {
            $style = ($ligne['poste_budgetaire'] == 'TOTAL') ? "background-color:#C7E37F; font-weight:bold;" : "";
            echo "<tr style='$style'>
                    <td>{$ligne['poste_budgetaire']}</td>
                    <td>{$ligne['montant_2025']}</td>
                  </tr>";
        }
        echo "</table>";
        echo "</div>";
    }

    echo "</div>";

    mysqli_close($connexion);
}
echo "<br><a href='repartition1.html'><button>Retour à la repartition</button></a>";
echo "<a href='Liste_des_tableau.php' type='submit'>Retour a la liste</a href='Recettes.php'>

// Appel de la fonction
afficherTableauxCoteACote();
?>