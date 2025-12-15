<?php

// Fonction qui permet de controler la validité d'une date.
function controlerDate(string $valeur): bool {
    if (preg_match("/^(\d{1,2})[\/|\-|\.](\d{1,2})[\/|\-|\.](\d\d)(\d\d)?$/", $valeur, $regs)) {
        $jour = ($regs[1] < 10) ? "0" . $regs[1] : $regs[1];
        $mois = ($regs[2] < 10) ? "0" . $regs[2] : $regs[2];
        if ($regs[4]) {
            $an = $regs[3] . $regs[4];
        } else {
            return false;
        }
        return checkdate((int)$mois, (int)$jour, (int)$an);
    } else {
        return false;
    }
}
// Fonction qui permet de controler la validité d'une heure.
function controlerHeure($heure) {
    // Expression régulière pour valider l'heure au format 00:00
    $pattern = '/^(?:[01]\d|2[0-3]):([0-5]\d)$/';

    // Vérifier si l'heure correspond au pattern
    if (preg_match($pattern, $heure)) {
        return true;
    } else {
        return false;
    }
}
// Fonction qui permet de controler la validité d'un numéro de téléphone.
function controlerTelephone($telephone) {
    $pattern = '/^0[1-9]([-. ]?[0-9]{2}){4}$/';
    if (preg_match($pattern, $telephone)) {
        return true;
    } else {
        return false;
    }
}


// Fonction de connexion à la base de données
function connecter(): ?PDO
{
    require_once('../../../private/configBD/config.php');


    // Options de connexion
    $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];

    // Connexion à la base de données
    try {
        $dsn = DB_HOST . DB_NAME;
        $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $connection;
    } catch (PDOException $e) {
        echo "Connexion à MySQL impossible : ", $e->getMessage();
        //exit(); // Arrêter l'exécution du script en cas d'échec de connexion
        return null;
    }
}
// Fonction qui permet de convertir une date au format anglais.
function dateFrToEn($datefr){
    $datefr = explode("-",$datefr);
    if(count($datefr)===3){
        $d = $datefr[0];
        $m = $datefr[1];
        $y = $datefr[2];
        $date_en = "$y-$m-$d";
        return $date_en;
    } 
    return false;
    
}
// Fonction qui permet de convertir une date au format français.
function dateEnToFr($dateen){
    $dateen = explode("-",$dateen);
    if(count($dateen)===3){
        $y = $dateen[0];
        $m = $dateen[1];
        $d = $dateen[2];
        $date_fr= "$d-$m-$y";
        return $date_fr;
    }
    return false;
}
// Classe Reservation
class Reservation
{   // Attributs
    private int $idR; // Numéro de reservation
    private string $nomClient; // nom du client
    private string $dateReservation; // date de réservation
    private string $heure; // heure de reservation
    private string $phone; // numéro de téléphone du client
    private string $commentaire; // commentaire (optionnel)
    private string $statut; // statut ( confirmée, annulée, en attente)
    private int $nbPersonnes; // nombre de personnes
    // Constructeur
    public function __construct(string $nomClient, string $dateReservation, string $heure, int $nbPersonnes,string $phone,string $commentaire,string $statut, int $idR = -1) {
        $this->setNomClient($nomClient);
        $this->setDateReservation($dateReservation);
        $this->setHeure($heure);
        $this->setNbPersonnes($nbPersonnes);
        $this->setPhone($phone);
        $this->setCommentaire($commentaire);
        $this->setStatut($statut);
        $this->setIdR($idR);
    }

    // Setters
    public function setStatut($statut) {
        $this->statut = $statut;
    }
    
    public function setCommentaire($commentaire) {
        $this->commentaire = $commentaire;
    }
    
    public function setPhone($phone) {
        $this->phone = $phone;
    }
    
    public function setNomClient(string $nom) {
        $this->nomClient = $nom;
    }

    public function setDateReservation(string $date) {
        $this->dateReservation = $date;
    }

    public function setHeure(string $heure) {
        $this->heure = $heure;
    }

    public function setNbPersonnes(int $nb) {
        $this->nbPersonnes = $nb;
    }

    public function setIdR(int $id) {
        $this->idR = $id;
    }

    // Getters
    public function getStatut() {
        return $this->statut;
    }
    
    public function getCommentaire() {
        return $this->commentaire;
    }
    
    public function getPhone() {
        return $this->phone;
    }
    
    public function getNomClient(): string {
        return $this->nomClient;
    }

    public function getDateReservation(): string {
        return $this->dateReservation;
    }

    public function getHeure(): string {
        return $this->heure;
    }

    public function getNbPersonnes(): int {
        return $this->nbPersonnes;
    }

    public function getIdR(): int {
        return $this->idR;
    }
    // Affichage de l'objet
    public function __toString(): string {
        return $this->getNomClient() . " | " . $this->getDateReservation() . " à " . $this->getHeure() . " pour " . $this->getNbPersonnes() . " personnes";
    }

    // Enregistrer l'objet dans la base donnée
    public function enregistrer(): bool {
        var_dump($this->phone);
        $connection = connecter();
        $requete = "INSERT INTO Reservation (nomClient, dateReservation, heure, nbPersonnes, statut, commentaire, telephone)
        VALUES (:nom, :dateR, :heur, :nb, :stat, :comment,:phon)";
        $donnees = $connection->prepare($requete);

        $donnees->bindParam(":nom", $this->nomClient);
        $donnees->bindParam(":dateR", $this->dateReservation);
        $donnees->bindParam(":heur", $this->heure);
        $donnees->bindParam(":nb", $this->nbPersonnes);
        $donnees->bindParam(":stat", $this->statut);
        $donnees->bindParam(":comment", $this->commentaire);
        $donnees->bindParam(":phon", $this->phone);

        $ok = $donnees->execute();

    
        if ($ok) {
            $this->idR = (int)$connection->lastInsertId(); // Je met à jour mon idR
        }
    
        $connection = null;
        return $ok;
    }
    

    // Modifier l'objet dans la base de données
    public function modifier(string $nom,string $date, string $heure, int $nb,$phone,$commentaire,$statut): bool {
        if ($this->idR != -1) {
            $connection = connecter();
            $requete = "UPDATE Reservation 
                        SET nomClient = :nom, dateReservation = :dateR, heure = :heur, nbPersonnes = :nb, telephone = :phon, commentaire = :comment,statut = :stat
                        WHERE idR = :id";
            $donnees = $connection->prepare($requete);
            $donnees->bindParam(":nom", $nom);
            $donnees->bindParam(":dateR", $date);
            $donnees->bindParam(":heur", $heure);
            $donnees->bindParam(":nb", $nb);
            $donnees->bindParam(":phon", $phone);
            $donnees->bindParam(":comment", $commentaire);
            $donnees->bindParam(":stat", $statut);
            $donnees->bindParam(":id", $this->idR);
            $ok = $donnees->execute();
            $connection = null;
            return $ok;
        }
        return false;
    }

    // Supprimer  l'objet dans la base de données
    public function supprimer(): bool {
        if ($this->idR != -1) {
            $connection = connecter();
            $requete = "DELETE FROM Reservation WHERE idR = :id";
            $donnees = $connection->prepare($requete);
            $donnees->bindParam(":id", $this->idR);
            $ok = $donnees->execute();
            $connection = null;
            return $ok;
        }
        return false;
    }
}

?>