<?php
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    ini_set('log_errors', '1');

    session_start();

    require __DIR__ . '/../vendor/autoload.php';
    require __DIR__ . '/../config/config.php';
    require_once RACINE . '/app/helpers.php';
    require RACINE . "/config/routes.php";

    Flight::set('flight.views.path', RACINE . '/app/Views');

    Flight::set('flight.log_errors', true);
    Flight::set('flight.debug', true);
    
    Flight::map('notFound', function(){
        erreur('404', '404 introuvable');
    });

    Flight::start();
?>