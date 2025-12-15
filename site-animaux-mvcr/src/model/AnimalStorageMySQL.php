<?php
include_once 'AnimalStorage.php';

class AnimalStorageMySQL implements AnimalStorage {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
        
    }

    public function read($id){
        $requete = "SELECT name,species,age,path FROM animals WHERE id=:id;";
        $donnees = $this->pdo->prepare($requete);
        $donnees -> bindParam(":id",$id);
        $isValid = $donnees->execute();
        $animal = $donnees->fetch(PDO::FETCH_OBJ);
        if($animal != false){
            $a = new Animal($animal->name,$animal->species,$animal->age,$animal->path);
            return $a;
        }
        return false;
    }
    public function readAll(){
        $requete = "SELECT * FROM animals;";
        if($this->pdo != null){
            $resultat = $this->pdo->query($requete);
            $donnees =  $resultat->fetchAll(PDO::FETCH_OBJ);
            $animals = [];
            foreach($donnees as $animal){
                $a = new Animal($animal->name,$animal->species,$animal->age,$animal->path);
                $animals[$animal->id] = $a;
            }
            return $animals;
        }
        return false;
    }
    // méthode permettant de créer un animal
    public function create(Animal $a){
        $requete = "INSERT INTO animals (name, species,age,path) VALUES (:name, :species, :age, :path)";
        $donnees = $this->pdo->prepare($requete);
        $name = $a->getName();
        $species = $a->getSpecies();
        $age = $a->getAge();
        $path = $a->getPath();
        $donnees -> bindParam(":name",$name);
        $donnees -> bindParam(":species",$species);
        $donnees -> bindParam(":age",$age);
        $donnees -> bindParam(":path",$path);
        $donnees -> execute();
        $id = $this->pdo->lastInsertId();
        return $id;

    } 
    // supprimer un animal dans la bd retourne true si tout s'est bien passé
    public function delete($id){
        $requete = "DELETE FROM animals WHERE id=:id;";
        $donnees = $this->pdo->prepare($requete);
        $donnees -> bindParam(":id",$id);
        $ok = $donnees -> execute();
        if($ok){
            return true;
        }
        return false;
    } 
    //method qui permet de modifier un animal dans la bd si tout s'est bien passé
    public function update($id, Animal $a){
        throw new Exception("not yet implemented");
    }

    
}