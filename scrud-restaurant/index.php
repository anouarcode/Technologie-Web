<?php

include('donnees.php');
error_reporting(E_ALL & ~E_WARNING); 

// Détection de l'action à effectuer
$action = isset($_GET['action']) ? trim($_GET['action']) : "afficher";
// Choix du contenu principal
switch ($action) {
    // Page A propos
    case "apropos" :
        // Construction du code d'affichage des informations
        $corps =   "
                   <div class='aboutme'>
                   <h2 class=section-title>À Propos</h2>
                    <p><strong>Numéro étudiant :</strong> 22312194</p>
                    <p><strong>Nom :</strong> ABDOUL-BASSIT</p>
                    <p><strong>Prénom :</strong> Anouar</p>
                    <p><strong>Groupe de TP :</strong> Groupe 4A</p>

                    <h2>Points réalisés</h2>
                    <ul>
                        <li>Insertion d'objets dans la base de données</li>
                        <li>Suppression d'objets de la base de données</li>
                        <li>Mise à jour des objets dans la base de données</li>
                        <li>Visualisation globales de tout les objets présents dans la base de données</li>
                        <li>Visualisation indépendante de chaque objet</li>
                        <li>Filtrage des objets selon chacun des attributs</li>
                    </ul>

                    <h2>Informations supplémentaires</h2>
                    <p>Cette application Web est destinée à un usage interne d'un restaurant pour la gestion des réservations.</p>
                    </div>";
        $zonePrincipale = $corps;
        break;
    // Page de la visualisation-indépendante d'un objet.
    case "detail" :
        // Récuprération des informations
        $idR = $_GET["idR"];
        $connection = connecter();
        $requete = "SELECT * FROM Reservation WHERE idR=$idR";
        $resultat = $connection->query($requete);
        $donnees =  $resultat->fetch(PDO::FETCH_ASSOC);
        $nomClient =  $donnees["nomClient"];
        $dateReservation = $donnees["dateReservation"];
        $dateReservation = dateEnToFr($dateReservation);
        $nbPersonnes = $donnees["nbPersonnes"];
        $heure = $donnees["heure"];
        $commentaire = $donnees["commentaire"];
        $phone = $donnees["telephone"];
        $statut = $donnees["statut"];
        // Gestion de la couleur du statut (orange, vert, rouge)
        $classStatut = 'statut';
        if (strtolower($statut) == 'confirmée') {
                $classStatut .= ' confirme';
        } else if (strtolower($statut) == 'en attente') {
                $classStatut .= ' attente';
        } else if (strtolower($statut) == 'annulée') {
                $classStatut .= ' annulee';
        }
        // gestion de l'affichage de la page
        $corps = "<div class='aboutme'>
                    <h2 class='section-title'>Détails de la réservation</h2>
                        <p>Réservation ID: <span class='value'>$idR</span></p>
                        <p>Nom du client : <span class='value'>$nomClient</span></p>
                        <p>Date : <span class='value'>$dateReservation</span></p>
                        <p>Heure : <span class='value' >$heure</span></p>
                        <p>Téléphone : <span class='value'>$phone</span></p>
                        <p>Nombre de personnes : <span class='value'>$nbPersonnes</span></p>";
        // Nettoyage du commentaire
        if (trim($commentaire) !== '') {
            $corps .= "<p>Commentaire : <span class='value'>$commentaire</span></p>";
        }
        // Ajout du statut et des boutons
        $corps .= "<p>Statut : <span class='$classStatut' >$statut</span></p>
            <p>
                <a class='btn btn-primary' href='index.php?action=modifier&idR=$idR'>Modifier</a>                                                       
                <a class='btn btn-secondary' href='index.php?action=afficher'>Retour</a>
            </p>
        </div>";
        $zonePrincipale = $corps;
        break;
    // Gestion du moteur de recherche
    case "rechercher" :
        $connection = connecter();
        // Supposons que $les_mots_cles contient les mots-clés sous forme de chaîne de caractères
        $les_mots_cles = $_GET["mot_cle"];
        $tableau_mots_cles = explode(" ", $les_mots_cles);
        $conditions = []; // Initialisation du tableau des conditions
        $bind_params = []; // Initialisation du tableau pour les paramètres liés
        $colonnes_recherche = ["nomClient", "dateReservation", "heure", "statut","telephone","idR","nbPersonnes","commentaire"];
        // Boucle pour chaque mot-clé
        foreach ($tableau_mots_cles as $mot) {
            $mot = rtrim($mot, "s");
            if (strlen($mot) > 3) {
                $sous_conditions = []; // conditions OR pour chaque colonne
                foreach ($colonnes_recherche as $colonne) {
                    $sous_conditions[] = "$colonne LIKE ?";
                    $bind_params[] = "%" . $mot . "%";
                }
                $conditions[] = "(" . implode(" OR ", $sous_conditions) . ")";
            }
        }
        
        if (empty($conditions)) {
            // Si aucune condition valide n'a été générée, on évite d'exécuter une requête vide
            $zonePrincipale = "<p>Aucun mot-clé valide fourni pour la recherche.</p>";
            break;
        }
        

        // Construction de la requête SQL
        $requete = "SELECT * FROM Reservation WHERE " . implode(" OR ", $conditions);
        // Connexion à la base de données et exécution de la requête préparée
        $statement = $connection->prepare($requete);
        $statement->execute($bind_params);
        // Récupération des résultats
        $resultats = $statement->fetchAll(PDO::FETCH_OBJ);
        $corps = "<h1>Liste des réservations</h1>";
        $corps .= "<div class='grid-container'>";
        $corps .= "<div class='item'>Réservations ID</div>";
        $corps .= "<div class='item'>Date de réservation</div>";
        $corps .= "<div class='item'>Heure</div>";
        $corps .= "<div class='item'>Statut</div>";
        $corps .= "<div class='item'>Action</div>";
        $corps .="</div>";
        foreach ($resultats as $reservation){
            $id = $reservation->idR;
            $dateR = $reservation->dateReservation;
            $statut = $reservation->statut;
            $classStatut = 'statut';
            if (strtolower($statut) == 'confirmée') {
                $classStatut .= ' confirme';
            } else if (strtolower($statut) == 'en attente') {
                $classStatut .= ' attente';
            } else if (strtolower($statut) == 'annulée') {
                $classStatut .= ' annulee';
            }
            // Convertion de la date au format Fr pour l'affichage
            $dateR = dateEnToFr($dateR);
            $heure = $reservation->heure;
            $corps .= "<div class='grid-container'><span><u><b>$id</b></u></span>
                      <span>$dateR</span>
                      <span>$heure</span>
                      <span class='$classStatut'>$statut</span>
                      <span>
                      <a href='index.php?action=detail&idR=$id'><span class='icon'><img src='images/visibility.svg'></span></a>
                      <a href='index.php?action=modifier&idR=$id'><span class='icon'><img src='images/edit.svg'></span></a>
                      <a href='index.php?action=supprimer&idR=$id'><span class='icon'><img src='images/delete.svg'></span></a>
                      </span>
                      </div>";
        }

        $query = null;
        $connection = null;
        $zonePrincipale = $corps;
        break;

    // Page verifier la connection au BD 
    case "tester"  :
        $test = connecter();
        $content ="";
        if($test !== null){
            $content = "<div class='aboutme'><h1>Connexion établie</h1></div>";
        } else {
            $content = "<div class='aboutme'><h1>Connexion échouée</h1></div>";
        }
        $zonePrincipale = $content;
        $test = null;
        break;
    //Page de la visualisation globales des objets
    case "afficher":
        $corps = "<h1 class='section-title'>Liste des réservations</h1>";
        $connection = connecter();
        if(isset($connection)){
            $requete = "SELECT * FROM Reservation";
            $query = $connection->query($requete);
            $query->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'>Réservations ID</div>";
            $corps .= "<div class='item'>Date de réservation</div>";
            $corps .= "<div class='item'>Heure</div>";
            $corps .= "<div class='item'>Statut</div>";
            $corps .= "<div class='item'>Action</div>";
            $corps .="</div>";
            foreach ($query as $reservation){
                $id = $reservation->idR;
                $dateR = $reservation->dateReservation;
                $statut = $reservation->statut;
                $classStatut = 'statut';
                if (strtolower($statut) == 'confirmée') {
                    $classStatut .= ' confirme';
                } else if (strtolower($statut) == 'en attente') {
                    $classStatut .= ' attente';
                } else if (strtolower($statut) == 'annulée') {
                    $classStatut .= ' annulee';
                }

                $dateR = dateEnToFr($dateR);
                $heure = $reservation->heure;
                $corps .= "<div class='grid-container'><span><u><b>$id</b></u></span>
                        <span>$dateR</span>
                        <span>$heure</span>
                        <span class='$classStatut'>$statut</span>
                        <span>
                        <a href='index.php?action=detail&idR=$id'><span class='icon'><img src='images/visibility.svg' alt='icon'></span></a>
                        <a href='index.php?action=modifier&idR=$id'><span class='icon'><img src='images/edit.svg' alt='icon'></span></a>
                        <a href='index.php?action=supprimer&idR=$id'><span class='icon'><img src='images/delete.svg' alt='icon'></span></a>
                        </span>
                        </div>";
            }
        } else {
            $corps = "<p class='erreurSql'>Erreur, veuillez verifier la connexion</p>";
        }

        $query = null;
        $connection = null;
        $zonePrincipale = $corps;
        break;
    //  suppression d'un objet après confirmation
    case "delete":
        $connection = connecter();
        $idR = key_exists('idR', $_POST) ? $_POST['idR'] : null;
        if (isset($_POST['data'])) {
            // Décoder depuis l’URL
            $decoded = urldecode($_POST['data']);
            // Désérialiser
            $host = unserialize($decoded);
            $host->supprimer();
        }
        $corps = "<h1 class='delete-title'>Suppression de la réservation de ".$host->getNomClient() ."</h1>";
        $zonePrincipale = $corps;
        header("Location:index.php?action=afficher");
        break;
    // Mise à jour d'un objet dans la base de donnée après la confirmation
    case "update":
        $connection = connecter();
        $type = key_exists('type', $_POST) ? $_POST['type'] : null;
        $idR = key_exists('idR', $_POST) ? $_POST['idR'] : null;
        $statut = key_exists('statut', $_POST) ? $_POST['statut'] : null;
        $commentaire = key_exists('commentaire', $_POST) ? $_POST['commentaire'] : null;
        $nomClient = key_exists('nomClient', $_POST) ? $_POST['nomClient'] : null;
        $phone = key_exists('phone', $_POST) ? $_POST['phone'] : null;
        $nbPersonnes = key_exists('nbPersonnes', $_POST) ? $_POST['nbPersonnes'] : null;
        $heure = key_exists('heure', $_POST) ? $_POST['heure'] : null;
        $dateReservation = key_exists('dateReservation', $_POST) ? $_POST['dateReservation'] : null;
        // Échapper les valeurs de chaînes de caractères pour une requête
        $host = new Reservation($nomClient, $dateReservation ,$heure,$nbPersonnes,$phone,$commentaire,$statut,$idR);
        $dateReservation = dateFrToEn($dateReservation);
        $host->modifier($nomClient,$dateReservation,$heure,$nbPersonnes,$phone,$commentaire,$statut,$idR);
        header("Location:index.php?action=afficher");
        break;
    // Récupération des informations actuelles et pré-chargement du formulaire
    case "modifier":
        // Récupérer les informations actuelles de la réservation
        $idR = $_GET["idR"];
        $connection = connecter();
        $requete = "SELECT * FROM Reservation WHERE idR=$idR";
        $resultat = $connection->query($requete);
        $donnees =  $resultat->fetch(PDO::FETCH_ASSOC);
        $nomClient =  $donnees["nomClient"];
        $dateReservation = $donnees["dateReservation"];
        $dateReservation = dateEnToFr($dateReservation);
        $nbPersonnes = $donnees["nbPersonnes"];
        $heure = $donnees["heure"];
        $commentaire = $donnees["commentaire"];
        $phone = $donnees["telephone"];
        $statut = $donnees["statut"];
        $cible = "confirmer_modifier";
        include("formulaireReservation.html");
        $zonePrincipale = $corps;
        $connection = null;
        break;
    // Traitement des informations reçues à partir de la case modifier 
    case "confirmer_modifier":
        $idR = $_POST["idR"];
        $nomClient = $_POST["nomClient"];
        $dateReservation = $_POST["dateReservation"];
        $phone =  $_POST["phone"];
        $heure =  $_POST["heure"];
        $nbPersonnes =  $_POST["nbPersonnes"];
        $statut =  $_POST["statut"];
        $commentaire =  $_POST["commentaire"];
        $erreur = [];
        if (empty($phone)) {
            $erreur["phone"] = "il manque un numéro de téléphone";
        } elseif (!controlerTelephone($phone) ) {
            $erreur["phone"] = "Numéro de téléphone incorrecte";
        }
        if (empty($heure)) {
            $erreur["heure"] = "il manque l'heure";
        } elseif (!controlerHeure($heure)) {
            $erreur["heure"] = "heure de réservation incorrecte";
        }

        if (empty($nomClient)) {
                $erreur["nomClient"] = "il manque un nom";
        } elseif (is_numeric($nom)) {
                $erreur["nomClient"] = "le nom ne doit pas être un nombre";
        } elseif (is_numeric($nom[0])) {
                $erreur["nomClient"] = "le nom ne doit pas commencer par un chiffre";
        }

        if (empty($dateReservation)) {
            $erreur["dateReservation"] = "il manque une date de réservation";
        } elseif (!controlerDate($dateReservation)) {
            $erreur["dateReservation"] = "date de réservation incorrecte";
        }
        $compteur_erreur = count($erreur);
        if ($compteur_erreur != 0) {
            $cible = "confirmer_modifier";
            include("formulaireReservation.html");
            $zonePrincipale = $corps;
        } else {
            $tab = '<form action="index.php?action=update" method="post">
                        <input type="hidden" name="idR" value="' . $idR . '">
                        <input type="hidden" name="nomClient" value="' . $nomClient . '">
                        <input type="hidden" name="dateReservation" value="' . $dateReservation . '">
                        <input type="hidden" name="phone" value="' . $phone . '">
                        <input type="hidden" name="heure" value="' . $heure . '">
                        <input type="hidden" name="nbPersonnes" value="' . $nbPersonnes . '">
                        <input type="hidden" name="commentaire" value="' . $commentaire . '">
                         <input type="hidden" name="statut" value="' . $statut. '">
                        <p>Êtes-vous sûr de vouloir modifier les informations de cette réservation ?</p>
                        <p><b>' . $nomClient . '</b> (réservé le ' . $dateReservation . ')</p>
                        <p>
                            <input type="submit" value="Confirmer la modification" class="btn btn-success">
                            <a href="index.php?action=afficher" class="btn btn-secondary">Annuler</a>
                        </p>
                    </form>';

            $zonePrincipale = $tab;
        }
        break;
    // Insertion d'un objet dans la base de donnée, les informations sont récupérées depuis le formulaire.
    case "saisir": // Saisie via le formulaire
        $idR = "";
        $cible = 'saisir'; //insertion des données
        if (!isset($_POST["nomClient"]) && !isset($_POST["dateReservation"])) {
            // Affichage du formulaire
            include("formulaireReservation.html");
            $zonePrincipale = $corps;
       
        } else {

            // Traitement des données du formulaire
            // Récupération des données
            $nomClient = isset($_POST['nomClient']) ? trim($_POST['nomClient']) : null;
            $dateReservation = isset($_POST['dateReservation']) ? trim($_POST['dateReservation']) : null;
            $heure = isset($_POST['heure']) ? trim($_POST['heure']) : null;
            $nbPersonnes = isset($_POST['nbPersonnes']) ? trim($_POST['nbPersonnes']) : null;
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
            $statut = isset($_POST['statut']) ? trim($_POST['statut']) : null;
            $commentaire = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : null;
            $erreur = [];
            // Vérification des champs
            if (empty($nomClient)) {
                $erreur["nomClient"] = "il manque un nom";
            } elseif (is_numeric($nom)) {
                $erreur["nomClient"] = "le nom ne doit pas être un nombre";
            } elseif (is_numeric($nom[0])) {
                $erreur["nomClient"] = "le nom ne doit pas commencer par un chiffre";
            }
            if (empty($phone)) {
                $erreur["phone"] = "il manque un numéro de téléphone";
            } elseif (!controlerTelephone($phone) ) {
                $erreur["phone"] = "Numéro de téléphone incorrecte";
            }
            if (empty($dateReservation)) {
                $erreur["dateReservation"] = "il manque une date de réservation";
            } elseif (!controlerDate($dateReservation)) {
                $erreur["dateReservation"] = "date de réservation incorrecte";
            }

            if (empty($heure)) {
                $erreur["heure"] = "il manque l'heure";
            } elseif (!controlerHeure($heure)) {
                $erreur["heure"] = "heure de réservation incorrecte";
            }

            // Comptage des erreurs
            $compteur_erreur = count($erreur);

            // Traitement en fonction du nombre d'erreurs
            if ($compteur_erreur == 0) {
                $dateReservation= dateFrToEn($dateReservation);
                $host = new Reservation($nomClient, $dateReservation ,$heure,$nbPersonnes,$phone,$commentaire,$statut);
                $host->enregistrer();
                $date = dateEnToFr($host->getDateReservation());
                $corps = "<p class='aboutme'>Réservation de : <span class='client-name'>" . $host->getNomClient() . "</span> le <span class='reservation-date'>" . $date . "</span> avec comme clé principale <u class='reservation-id'>" . $host->getIdR() . " enregistrée</u><br/></p>";
                $zonePrincipale = $corps;

            } else {
                // Affichage du formulaire avec les erreurs
                include("formulaireReservation.html");
                $zonePrincipale = $corps;
            }
        }
        break;
    // Récupération des informations, sérialization de l'objet et demande de confirmation
    case "supprimer": 
        $connection = connecter();
        $idR = $_GET["idR"];
        $requete = "SELECT * FROM Reservation WHERE idR=$idR";
        $resultat = $connection->query($requete);
        $donnees =  $resultat->fetch(PDO::FETCH_ASSOC);
        $nom =  $donnees["nomClient"];
        $dateR = $donnees["dateReservation"];
        $heure = $donnees["heure"];
        $nbPersonnes = $donnees["nbPersonnes"];
        $phone = $donnees["telephone"];
        $statut = $donnees["statut"];
        $commentaire = $donnees["commentaire"];
        $host = new Reservation($nom, $dateR,$heure, $nbPersonnes,$phone,$commentaire,$statut,$idR); 
        $serialized = serialize($host);   
        $encoded = urlencode($serialized);                            
        $tab = '<form action="index.php?action=delete" method="post">
                <input type="hidden" name="type" value="' . 'confirmdelete' . '">
                <input type="hidden" name="data" value="' .$encoded .'">
                <input type="hidden" name="idR" value="' . $idR. '">
                <div class="confirmation-message">
                    <p class=aboutme>Êtes-vous sûr de vouloir supprimer cette personne ?</p>
                    <div>
                        <input type="submit" value="Supprimer" class="btn btn-primary">
                        <a href="index.php?action=afficher" class="btn btn-secondary">Annuler</a>
                    </div>
            </div>
        </form>';
        
        $corps = $tab;
        $zonePrincipale=$corps ;
        $connection = null;
        break;
}

// Inclusion du squelette HTML
include("squelette.php");
?>
