<?php
require_once "Animal.php";
class AnimalBuilder {
    private array $data;
    private $errors;
    public const NAME_REF = "name";
    public const SPECIES_REF = "species";
    public const AGE_REF = "age";
   // public const PATH_REF = "path";

    public function __construct($data){
        $this->data = $data;
        $this->errors = null;
    }

    public function getData(){
        return $this->data;
    }

    public function getErrors(){
        return $this->errors;
    }

    public function createAnimal(){
        $a = new Animal($this->data[AnimalBuilder::NAME_REF],$this->data[AnimalBuilder::SPECIES_REF],$this->data[AnimalBuilder::AGE_REF]);
        return $a; 
    }

    public function isValid() {
        if(empty($this->data[AnimalBuilder::NAME_REF])){
           $this->errors = "il manque le nom";
        } else if(empty($this->data[AnimalBuilder::SPECIES_REF])){
            $this->errors = "il manque l'espèce";
        } else if(empty($this->data["age"])){
            $this->errors = "il manque l'age";
        } else if($this->data[AnimalBuilder::AGE_REF] < 0){
            $this->errors = "l'age doit être positif";
        }else if ($_FILES["image"]["error"] == 4) {
            $this->errors = "il manque l'image";
        }
        else if(!$this->isValidFormat()){
            $this->errors = "image invalide";
        }
        return $this->errors === null; 
    }
    
    public function isValidFormat(){
         if(key_exists("image",$_FILES)){
            $extensions = [
                IMAGETYPE_PNG => ".png",
                IMAGETYPE_JPEG => ".jpg",
                
            ];
            if ($_FILES["image"]["error"] !== 0) {
                return false;
            }
            $imageType = exif_imagetype($_FILES["image"]["tmp_name"]);
            if ($imageType !== IMAGETYPE_PNG && $imageType !== IMAGETYPE_JPEG ) {
                    return false;
            }
            return true;
         }
         return true;

    }


    









}