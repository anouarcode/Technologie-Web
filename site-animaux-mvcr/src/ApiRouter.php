<?php
include_once 'view/ViewApi.php';
include_once 'control/Controller.php';
class ApiRouter {
     public function main($storage) {
        $view = new ViewApi();
        $controller = new Controller($view,$storage);
        if(key_exists("PATH_INFO",$_SERVER)){
            $id = $_SERVER["PATH_INFO"];
            $offset = strlen($id)-1;
            $id = substr($id,-($offset));
            if($id === "animaux"){
                $controller->showList();
            }
            else {
                $offset = strlen($id)-8;
                $id = substr($id,-($offset));
                $controller->showInformation($id);
            }
            

        } else {
            $controller->showHomePage();
        }
        $view->render();
    }
}