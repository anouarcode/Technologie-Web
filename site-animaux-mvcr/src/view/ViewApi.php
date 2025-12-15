<?php
require_once "View.php";
class ViewApi extends View{
    private $content;
    public function __construct(){
       $this->content = "";
    }

    public function render() {
        header('Access-Control-Allow-Origin: *');
        header('Content-Type: application/json');
        echo $this->content;
    }
    public function prepareListPage($storage){
        $tab = [];
        foreach($storage->readAll() as $id => $animal){
            $name = htmlspecialchars($animal->getName(), ENT_QUOTES, 'UTF-8');
            $tab[] = [
                'id'=> $id,
                "nom" => $name
            ];

        }
        $this->content =  json_encode($tab,JSON_UNESCAPED_UNICODE);
    }

    public function prepareAnimalPage($animal){
        $nom =  htmlspecialchars($animal->getName(), ENT_QUOTES, 'UTF-8');
        $espece = htmlspecialchars($animal->getSpecies(), ENT_QUOTES, 'UTF-8');
        $age = $animal->getAge();
        $tab = [
            "nom" => $nom,
            "espece" => $espece,
            "age" => $age
        ];
       $this->content = json_encode($tab,JSON_UNESCAPED_UNICODE);
    }

    public function prepareUnknownAnimalPage(){
        $this->content = json_encode([]);


    }
    
}