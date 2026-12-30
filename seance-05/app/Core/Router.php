<?php 
    namespace App\Core;

    use App\Core\Controller;

    class Router{
        public static function repartir(): void{
            $methode = Request::methode();
            $chemin = Request::chemin();
            $routes = require RACINE . '/config/routes.php';

            $chemin_connu = false;

            foreach($routes as [$methode_route, $motif, $action]){
                if(preg_match($motif, $chemin, $trouve) !== 1){
                    continue;
                }
                $chemin_connu = true;

                if($methode_route !== $methode){
                    continue;
                }

                array_shift($trouve);

                    [$classe, $methode] = $action;

                $controller = new $classe();
                $controller->$methode(...$trouve);

                return;
            }
            
            if($chemin_connu){
                Controller::erreur(405,"Méthode non autorisée pour cette adresse.");
            }
            else{
                Controller::erreur(404,"Page introuvable");
            }
        }
    }

?>