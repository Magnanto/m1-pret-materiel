<?php 
    namespace App\Controllers;
    
    use App\Core\Controller;
    class AccueilController{
        public function index(): void{
            Controller::vue('accueil', "Accueil", []);
            // echo('ok');
        }
    }
?>