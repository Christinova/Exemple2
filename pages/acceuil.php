<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
</head>
<link rel="stylesheet" href="../css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.
css" rel="stylesheet">

<body>

    <nav class="navbar bg-body-tertiary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">BDC :Budget Des Citoyens</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Avant_propos.php">Avant_propos</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Sommaire
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="Tableau1.php">Perspectives
                                        économiques</a></li>
                                <li><a class="dropdown-item" href="Recettes.php">Recettes</a></li>
                                <li><a class="dropdown-item" href="Depenses.php">Dépenses</a></li>
                                <li><a class="dropdown-item" href="#">Déficit Budgétaires</a></li>
                                <li><a class="dropdown-item" href="#">Extraits de dispositions fiscales et
                                        douanières</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="Liste_des_tableau.php">Liste des Tableaux</a></li>
                                <li><a class="dropdown-item" href="Liste_des_Figures.php">Liste des Figures</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <header>
        <div class="text-center mt-5 pt-5">
            <h1>BDC</h1>
            <h2>Budget des citoyens</h2>
            <h3>Relatif à la Loi de finances 2025</h3>
            <img src="../img/logo.png" alt="Logo BDC" style="width:150px; margin-top:10px;">
            <h5>DB (Direction du Budget)</h5>
        </div>
    </header>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle
.min.js"></script>

</html>