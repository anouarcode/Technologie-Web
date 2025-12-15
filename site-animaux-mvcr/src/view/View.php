<?php
include_once "Router.php";
require_once "model/AnimalBuilder.php";
class View {
    private $title;
    private $content;
    private $router;
    private $animalsURL;
    private $createURL;
    private $indexURL;
    private $feedback;
    public function __construct($router,$feedback=""){
        $this->title = "";
        $this->content = "";
        $this->router = $router;
        $this->feedback = $feedback;
        $this->animalsURL = $this->router->getAnimalsURL();
        $this->createURL = $this->router->getAnimalCreationURL();
        $this->indexURL = $this->router->getIndexURL();
       
    }

    public function getTitle(){
        return $this->title;
    }

    public function getContent(){
        return $this->content;
    }

    public function render() {
       $title = $this->title;
       $content = $this->content;
       include_once 'squelette.php';
    }

    public function prepareTestPage(){
        $this->title = "Page Test";
        $this->content = 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
                          Lorem Ipsum has been the industry 
                          standard dummy text ever since the 1500s, 
                          when an unknown printer took a galley of type and scrambled it to 
                          make a type specimen book. It has survived not only five centuries, 
                          but also the leap into electronic typesetting, remaining essentially unchanged.
                          It was popularised in the 1960s with the release of Letraset sheets containing 
                          Lorem Ipsum passages, and more recently with desktop publishing software like Aldus 
                          PageMaker including versions of Lorem Ipsum';
        
    }

    public function prepareAnimalPage($animal){
        $nom = htmlspecialchars($animal->getName());
        $espece = htmlspecialchars($animal->getSpecies());
        $age = $animal->getAge();
        $path = $animal->getPath();
        $imgUrl = $this->router->getImageURL().$path;
        $this->title = ("Page sur " . $nom);
        $this->content = "<p>" . ($nom . " est un animal de l'espèce  " . $espece . " agé de  " . $age ." ans.") ."</p> <img src=".$imgUrl." alt='image' width=200 height=200 >";
    }

    public function prepareUnknownAnimalPage(){
        $this->title = "Inconnu";
        $this->content = "<p>Animal inconnu</p>";


    }

    public function InitPage(){
        $this->title = "Page des animaux";
        $this->content = "<p>Entrer le nom de l'animal dans l'url</p>";
    }

    public function prepareListPage($storage){
        $this->title = "Liste des animaux";
        $liste = "<ul>";
        foreach($storage->readAll() as $id => $animal){
            $name = htmlspecialchars($animal->getName());
            $url = $this->router->getAnimalURL($id);
            $liste .= "<li><a href=$url>$name</a></li>";
        }
        $liste .= "</ul>";
        $this->content = $liste;
    }

    public function prepareDebugPage($variable) {
        $this->title = 'Debug';
        $this->content = '<pre>'.htmlspecialchars(var_export($variable, true)).'</pre>';
    }

    public function prepareAnimalCreationPage($animal){
        $archive = $animal->getData();
        $errors = $animal->getErrors();
        $nom = $archive[$animal::NAME_REF];
        $espece = $archive[$animal::SPECIES_REF];
        $age = $archive[$animal::AGE_REF];
        $this->title = "Nouvel Animal";
        $url = $this->router->getAnimalSaveURL();
        $this->content = <<<EOF
              <p class="error">{$errors}</p>
              <form action={$url} enctype='multipart/form-data' method="POST">
                <label>
                     nom : <input name="name" type="text" value="{$nom}">
                </label>
                <label>
                     espèce : <input name="species" type="text" value="{$espece}">
                </label>
                <label>
                     age : <input name="age" type="number" value="{$age}">
                </label>
                <br> <br>

                <label>
                     Image : <input name="image" type="file">
                </label>
                <br> <br>
                <input type="submit" value="Ajouter">

              </form>
              

        EOF;
    }

    public function displayAnimalCreationSuccess($id){
        $url = $this->router->getAnimalURL($id);
        $this->router->POSTredirect($url,"success");
    }

    public function displayErrorUploadingImage($code){
        $this->title = "Erreur de chargement de l'image";
        $this->content = "<p>Code erreur : $code</p>";

    }
}