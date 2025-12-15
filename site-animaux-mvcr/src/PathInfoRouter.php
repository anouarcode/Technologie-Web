<?php
include_once 'view/View.php';
include_once 'control/Controller.php';
include_once 'model/AnimalStorageStub.php';
class PathInfoRouter {
    public function main($storage) {
        $view = key_exists('feedback',$_SESSION) ? new View($this,$_SESSION["feedback"]) : new View($this);
        $_SESSION["feedback"] = "";
        $controller = new Controller($view,$storage);
        if(key_exists("PATH_INFO",$_SERVER)){
            $id = $_SERVER["PATH_INFO"];
            $offset = strlen($id)-1;
            $id = substr($id,-($offset));
            if($id === "liste"){
                $controller->showList();
            } else if($id === "debug"){
                $controller->showDebug($storage);
            } else if($id === "nouveau"){
                $controller->createNewAnimal();
            } else if($id === "sauverNouveau"){
                $controller->saveNewAnimal($_POST);
            }
            else if($id === ""){
                $controller->showHomePage();

            }
            else {
                $controller->showInformation($id);
            }
            

        } else {
            $controller->showHomePage();
        }
        $view->render();
    }

    public function getAnimalURL($id){
        return "/L3/groupe-35/site.php/" . $id;
    }

    public function getAnimalCreationURL(){
        return "/L3/groupe-35/site.php/nouveau";
    }

    public function getAnimalsURL(){
        return "/L3/groupe-35/site.php/liste";
    }

    public function getAnimalSaveURL(){
        return "/L3/groupe-35/site.php/sauverNouveau";
    }

    public function getIndexURL(){
        return "/L3/groupe-35/site.php";

    }

    public function getImageURL(){
        return "/L3/groupe-35/images/";
    }

    public function  POSTredirect($url, $feedback){
        $_SESSION["feedback"] = $feedback;
        header("HTTP/1.1 303 See Other", true, 303);
        header("Location: $url");
        exit();

    }


}