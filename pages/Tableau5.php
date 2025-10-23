<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recettes_Non_Fiscale<</title>
</head>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.
css" rel="stylesheet">

<body>



    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand">Recettes_Non_Fiscale</a>
            <form class="d-flex" role="search">
                <a href="Recettes.php" class="btn btn-outline-primary" type="submit">Retour</a href="Recettes.php">
            </form>
        </div>
    </nav>


    <div class="container">
  <h5 class="text-center text-primary">Tableau5: Recettes Non Fiscales/h5> 
</div>
<?php

ini_set('display_error',1);
include 'Fonction.php';

    connexion();
 
 echo affiche_Tableau5();

?>
    <a href="Liste_des_tableau.php" class="btn btn-outline-primary" type="submit">Retour a la liste</a href="Recettes.php">

</body>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle
.min.js"></script>

</html>