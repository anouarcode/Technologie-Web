<?php
include_once 'view/View.php';
include_once 'control/Controller.php';
include_once 'model/AnimalStorageStub.php';
class Router {
    public function main($storage) {
        $view = new View($this);
        $controller = new Controller($view,$storage);
        if(key_exists("id",$_GET)){
            $id = $_GET["id"];
            $controller->showInformation($id);

        } else {
            $controller->showHomePage();
        }
        if(key_exists("action",$_GET)){
            $controller->showList();
        }
        $view->render();
    }

    public function getAnimalURL($id){
        return "site.php?id=" . $id;
    }
}