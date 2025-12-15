<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DînerBook - Réservations</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <header>
        <h1><img src='images/Loader.png' alt='logo'>DînerBook</h1>
        <p>    Gérez vos réservations en toute simplicité</p>
    </header>

    <hr>

    <div class="Ycontainer">
        <div class="Ymain">
            <?php echo $zonePrincipale; ?>
        </div>

        <div class="Ysidebar">
            <form action="index.php" method="GET" class="search-form">
                <input type="text" id="mot_cle" name="mot_cle" placeholder="Nom, heure, téléphone..." required>
                <input type="hidden" name="action" value="rechercher">
                <button type="submit" class="nav-link"><img src='images/find2.svg' alt='logo recherche'>Rechercher</button>
            </form>
              <div class="nav-links">
                    <a href="index.php?action=tester" class="nav-link">
                        <img src='images/database.svg' alt='logo BD'> Vérifier la connexion
                    </a>
                    <a href="index.php?action=afficher" class="nav-link">
                        <img src='images/assign.svg' alt='logo liste'> Liste des réservations
                    </a>
                    <a href="index.php?action=saisir" class="nav-link">
                        <img src='images/add.svg' alt='logo ajout'> Nouvelle réservation
                    </a>
                    <a href="index.php?action=apropos" class="nav-link">
                        <img src='images/contact.svg' alt='logo aboutme'> À propos
                    </a>
            </div>
        </div>
    </div>

    <hr>
</body>
</html>
