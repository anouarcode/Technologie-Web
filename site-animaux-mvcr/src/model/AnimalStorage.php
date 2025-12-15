<?php
require_once "Animal.php";
interface AnimalStorage {
    public function read($id);
    public function readAll();
    public function create(Animal $a); // méthode permettant de créer un animal
    public function delete($id); // supprimer un animal dans la bd retourne true si tout s'est bien passé
    public function update($id, Animal $a); // mettre à jour un animal, retourne true si tout s'est bien passé
}