<?php
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    ini_set('log_errors', '1');

    session_start();

    require __DIR__ . '/../vendor/autoload.php';

    Flight::set('flight.debug', true);
    Flight::set('flight.log_errors', true);

    require __DIR__ . '/../config/config.php';
    
    require_once RACINE . '/app/helpers.php';

    Flight::set('flight.views.path', RACINE . '/app/Views');

    require RACINE . "/config/routes.php";

    Flight::start();
    // use App\Core\Request;
    // use App\Core\Router;

    // $routeur = new Router(require RACINE . '/config/routes.php');
    // $routeur->repartir(new Request());
?>