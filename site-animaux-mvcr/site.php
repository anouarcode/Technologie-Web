<?php

/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
 */
set_include_path("./src");

/* Inclusion des classes utilisées dans ce fichier */
require_once("Router.php");
require_once("PathInfoRouter.php");
require_once("model/AnimalStorageMySQL.php");
require_once("model/Animal.php");
require_once('./utils/pdo.php');
session_name("animals");
session_start();

/*
 * Cette page est simplement le point d'arrivée de l'internaute
 * sur notre site. On se contente de créer un routeur
 * et de lancer son main.
 */
$pdo = connecter();
$storage = new AnimalStorageMySQL($pdo);
//$router = new Router();
$router = new PathInfoRouter();
$router->main($storage);
?>