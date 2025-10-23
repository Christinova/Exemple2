<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau1</title>
</head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.
css" rel="stylesheet">


<body>



    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand">Perspectives_economiques</a>
            <form class="d-flex" role="search">
                <a href="Tableau1.php" class="btn btn-outline-primary" type="submit">Retour</a href="Recettes.php">
            </form>
        </div>
    </nav>

    <a href="Liste_des_tableau.php" class="btn btn-outline-primary" type="submit">Retour a la liste</a href="Recettes.php">


    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-md-6 text-center">
                <?php

                ini_set('display_error', 1);
                include 'Fonction.php';

                connexion();

                echo affiche_Tableau2();

                ?>
            </div>

            <div class="col-md-6">
                <h2 class="text-center text-primary">Tableau2: Taux de croissance sectorielle</h2>
                <p class="text-muted">

                </p>

            </div>
        </div>
    </div>

   
</body>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle
.min.js"></script>

</html>