<?php
    session_start();

    require_once dirname(__DIR__) . '/src/config.php';
    require_once dirname(__DIR__) . "/src/helpers.php";
    require_once dirname(__DIR__) . "/src/router.php";
    require_once dirname(__DIR__) . "/src/actions.php";

    $routes = require dirname(__DIR__) . "/src/routes.php";
    
    header('Content-type: text/html; charset=UTF-8');

    $methode = $_SERVER['REQUEST_METHOD'];
    $uri = $_SERVER['REQUEST_URI'];
    $chemin = chemin_courant();
    $requete = ($_SERVER['QUERY_STRING'] ?? '');
    
    repartir($methode, $chemin, $routes);

    // echo("Méthode : " . $methode . "\n");
    // echo("URI     : " . $_SERVER['REQUEST_URI'] . "\n");
    // echo("Chemin  : " . $chemin . "\n");
    // echo("Requête : " . $requete . "\n");

?>