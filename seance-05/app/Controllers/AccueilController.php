<?php 
    namespace App\Controllers;
    
    use Flight;

    use App\Core\Controller;

    class AccueilController{

        public function index(): void{
            Flight::render('partials/header',['titre' => 'Accueil'], 'headerContent');
            Flight::render('accueil', [], 'contenu');
            Flight::render('partials/footer',[], 'footerContent');
            Flight::render('layout',[]);
            // echo('ok');
            // Controller::vue('accueil', "Accueil", []);
        }
    }
?>