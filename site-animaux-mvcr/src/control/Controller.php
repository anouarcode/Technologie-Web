<?php
include_once "model/AnimalBuilder.php";
class Controller {
    private $view;
    private $animalsTab;
    private $storage;

    public function __construct($view,$storage){
        $this->view = $view;
        $this->storage = $storage;
    }
    public function showInformation($id) {
        if($this->storage->read($id) != null){
            
            $this->view->prepareAnimalPage($this->storage->read($id));

        } else {
            $this->view->prepareUnknownAnimalPage();
        }
    }

    public function showHomePage(){
        $this->view->InitPage();
    }

    public function showList() {
        $this->view->prepareListPage($this->storage);
    }

    public function showDebug($variable){
        $this->view->prepareDebugPage($variable);
    }

    public function createNewAnimal(){
        $archive = array(AnimalBuilder::NAME_REF=>"",AnimalBuilder::SPECIES_REF=>"",AnimalBuilder::AGE_REF=>"");
        $this->view->prepareAnimalCreationPage(new AnimalBuilder($archive));
        
    }

    

    public function saveNewAnimal(array $data){
        $buildAnimal = new AnimalBuilder($data);
        if($buildAnimal->isValid()){

            $this->view->prepareAnimalCreationPage($buildAnimal);
            $path = $this->filePath($buildAnimal);
            $animal = $buildAnimal->createAnimal();
            $animal->setPath($path);
            $id = $this->storage->create($animal);
            $this->view->displayAnimalCreationSuccess($id);

        } else {
             $this->view->prepareAnimalCreationPage($buildAnimal);
        }
        
        
        
    }

    public function filePath($a){
        $extensions = [
                        IMAGETYPE_PNG => ".png",
                        IMAGETYPE_JPEG => ".jpg"
                        
                    ];
        if($a->isValidFormat()){
            $imageType = exif_imagetype($_FILES["image"]["tmp_name"]);
            $ext = $extensions[$imageType];
            $rand = random_int(0, 999999);
            $fileName = "uploadedFile" . $rand . $ext;
            $target = "/users/abdoulb231/www-dev/L3/groupe-35/images/" . $fileName;
            $ok = move_uploaded_file($_FILES["image"]["tmp_name"], $target);
            return $fileName;
        }
    }



}