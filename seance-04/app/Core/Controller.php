<?php 
    namespace App\Core;
    
    require RACINE . "/app/helpers.php";

    class Controller{
        public static function vue(string $gabarit, string $titre, array $donnees = []): void{
            extract($donnees, EXTR_SKIP);

            ob_start();
            
            require dirname(__DIR__) . "/Views/" . $gabarit . ".php";
            
            $contenu = ob_get_clean();

            require dirname(__DIR__) . "/Views/layout.php";
        }

        public static function rediriger($url): void{
            header("Location:" . url($url));
            exit;
        }
        public static function erreur(int $code, string $message): void{
            $donnees['code'] = $code;
            $donnees['message'] = $message;
            Controller::vue('erreur','Erreur',$donnees);
        }
    }
?>