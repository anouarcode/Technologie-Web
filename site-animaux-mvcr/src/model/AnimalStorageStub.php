<?php
include_once 'AnimalStorage.php';
class AnimalStorageStub implements AnimalStorage {
    private $animalsTab;
    public function __construct(){
        $this->animalsTab = array('medor' => new Animal("Médor","chien",5),'felix' => new Animal("Félix","chat",7),'denver' => new Animal("denver","dinosaure",700),);
    }

    public function read($id){
        if(key_exists($id,$this->animalsTab)){
           return $this->animalsTab[$id];
        }
        return null;
        
    }

    public function readAll(){
        return $this->animalsTab;
    }

    public function create(Animal $a){
       throw new Exception("not useful here");
    }
    public function delete($id){
       throw new Exception("not useful here");
        
    }
    public function update($id, Animal $a){
       throw new Exception("not useful here");

    }

}