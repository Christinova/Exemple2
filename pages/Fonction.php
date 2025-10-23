<?php

function connexion() {


    $connexion = mysqli_connect('localhost', 'root','','donnees');

    if (!$connexion) {
        die("Erreur de connexion à la base : " . mysqli_connect_error());
    }
    return $connexion;
}


function affiche_Tableau1(){
    $conn = connexion();

    $requete = "SELECT * FROM Tableau1";
    $resultat = mysqli_query($conn,$requete);

    if(mysqli_num_rows($resultat)>0){
        echo "<table border='1' cellspacing='0' cellpadding='8'>";
        echo "<tr style='background-color:#d1e7dd; font-weight:bold;'>
                <th>indicateur</th>
                <th>Année 2023</th>
                <th>Année 2024</th>
                <th>Année 2025</th>
              </tr>";
   

    while ($ligne = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($ligne['indicateur']) . "</td>";
        echo "<td>" . number_format($ligne['annee_2023'], 2, ',', ' ') . "</td>";
        echo "<td>" . number_format($ligne['annee_2024'], 2, ',', ' ') . "</td>";
        echo "<td>" . number_format($ligne['annee_2025'], 2, ',', ' ') . "</td>";
        echo "</tr>";
    }


    echo "</table>";
} 

else {

    mysqli_close($conn);
}

}


function affiche_Tableau2(){
    $conn = connexion();

    $requete = "SELECT * FROM Tableau2";
    $resultat = mysqli_query($conn,$requete);

    if(mysqli_num_rows($resultat)>0){
        echo "<div class='container d-flex justify-content-center mt-4'>";
        echo "<table class='table table-bordered table-hover text-center w-auto' >";   
        echo "<tr style='background-color:#d1e7dd; font-weight:bold;'>
                <th>secteur</th>
                <th>sous_secteur</th>
                <th>variation_2024</th>
                <th>variation_2025</th>
              </tr>";
   

    while ($ligne = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        echo "<td>" . $ligne['secteur'] . "</td>";
        echo "<td>" . $ligne['sous_secteur'] . "</td>";
        echo "<td>" . number_format($ligne['variation_2024'], 2, ',', ' ') . "</td>";
        echo "<td>" . number_format($ligne['variation_2025'], 2, ',', ' ') . "</td>";
        echo "</tr>";
    }


    echo "</table>"; echo"</div>";
} 

else {


    mysqli_close($conn);
}

}



function affiche_Tableau3() {
    $conn = connexion();

    $requete = "SELECT * FROM Tableau3";
    $resultat = mysqli_query($conn, $requete);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<div class='container d-flex justify-content-center mt-4'>";
        echo "<table class='table table-bordered table-hover text-center w-auto' >";    
        echo "<tr style='background-color:#d1e7dd; font-weight:bold;'>
                <th>Nature de l'impôt</th>
                <th>LFR 2024</th>
                <th>LFR 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            echo "<tr>";
            echo "<td>" . $ligne['nature_impot']. "</td>";
            echo "<td>" . number_format($ligne['lfr_2024'], 2, ',', ' ') . "</td>";
            echo "<td>" . number_format($ligne['lfr_2025'], 2, ',', ' ') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        echo"</div>";
    } else {
        echo "<p>Aucune donnée trouvée dans la table <strong>Tableau3</strong>.</p>";
    }

    mysqli_close($conn);
}


function affiche_Tableau4() {
    $conn = connexion();
    $requete = "SELECT * FROM Tableau4";
    $resultat = mysqli_query($conn, $requete);

    if (mysqli_num_rows($resultat) > 0) {
       // echo "<div class='container d-flex justify-content-center mt-4'>";
        echo "<table border='1' cellspacing='0' cellpadding='8'>";
        echo "<tr style='background-color:#cff4fc; font-weight:bold;'>
                <th>Nature du droit ou taxe</th>
                <th>LFR 2024</th>
                <th>LF 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                    <td>" . htmlspecialchars($ligne['nature_droit_tax']) . "</td>
                    <td>" . number_format($ligne['lfr_2024'], 2, ',', ' ') . "</td>
                    <td>" . number_format($ligne['lf_2025'], 2, ',', ' ') . "</td>
                  </tr>";
        }

        echo "</table>";
      //  echo "</div>";
    } else {
        echo "<p>Aucune donnée trouvée dans la table <strong>Tableau4</strong>.</p>";
    }

    mysqli_close($conn);
}


function affiche_Tableau5() {
    $conn = connexion();
    $requete = "SELECT * FROM Tableau5";
    $resultat = mysqli_query($conn, $requete);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<div class='container d-flex justify-content-center mt-4'>";
        echo "<table border='1' cellspacing='0' cellpadding='8'>";
        echo "<tr style='background-color:#fff3cd; font-weight:bold;'>
                <th>Nature de la recette</th>
                <th>LFR 2024</th>
                <th>LF 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                    <td>" . htmlspecialchars($ligne['nature_recette']) . "</td>
                    <td>" . number_format($ligne['lfr_2024'], 2, ',', ' ') . "</td>
                    <td>" . number_format($ligne['lf_2025'], 2, ',', ' ') . "</td>
                  </tr>";
        }
        echo "</table>";echo "</div>";
    } else {
        echo "<p>Aucune donnée trouvée dans la table <strong>Tableau5</strong>.</p>";
    }

    mysqli_close($conn);
}


function affiche_Tableau6() {
    $conn = connexion();
    $requete = "SELECT * FROM Tableau6";
    $resultat = mysqli_query($conn, $requete);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<div class='container d-flex justify-content-center mt-4'>";
        echo "<table border='1' cellspacing='0' cellpadding='8'>";
        echo "<tr style='background-color:#f8d7da; font-weight:bold;'>
                <th>Type de don</th>
                <th>LF 2024</th>
                <th>LF 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                    <td>" . htmlspecialchars($ligne['type_don']) . "</td>
                    <td>" . number_format($ligne['lf_2024'], 2, ',', ' ') . "</td>
                    <td>" . number_format($ligne['lf_2025'], 2, ',', ' ') . "</td>
                  </tr>";
        }
        echo "</table>";echo "</div>";
    } else {
        echo "<p>Aucune donnée trouvée dans la table <strong>Tableau6</strong>.</p>";
    }

    mysqli_close($conn);
}


function affiche_Tableau7() {
    $conn = connexion();
    $requete = "SELECT * FROM Tableau7";
    $resultat = mysqli_query($conn, $requete);

    if (mysqli_num_rows($resultat) > 0) {
        echo "<table border='1' cellspacing='0' cellpadding='8'>";
        echo "<tr style='background-color:#e2e3e5; font-weight:bold;'>
                <th>Rubrique</th>
                <th>LFR 2024</th>
                <th>LF 2025</th>
              </tr>";

        while ($ligne = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                    <td>" . htmlspecialchars($ligne['rubrique']) . "</td>
                    <td>" . number_format($ligne['lfr_2024'], 2, ',', ' ') . "</td>
                    <td>" . number_format($ligne['lf_2025'], 2, ',', ' ') . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Aucune donnée trouvée dans la table <strong>Tableau7</strong>.</p>";
    }

    mysqli_close($conn);
}

?>
