<?php 
    function chemin_courant(): string{
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH ?: '/');
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }
    
    function erreur(int $code): array{
        $erreur = [];
        $erreur['code'] = $code;
        if($code == 404){
            $erreur['message'] = 'Page introuvable.';
        }
        elseif($code == 405){
            $erreur['message'] = 'Méthode non autorisée pour cette adresse.';
        }
        return $erreur;
    }

    function e(string $texte): string{
        return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
    }

    function rediriger($url): void{
        header("Location:" . url($url));
        exit;
    }

    function vue(string $gabarit, string $titre, array $donnees = []): void{
        extract($donnees, EXTR_SKIP);

        ob_start();
        
        require dirname(__DIR__) . "/templates/" . $gabarit . ".php";
        
        $contenu = ob_get_clean();

        require dirname(__DIR__) . "/templates/layout.php";
    }

    function url(string $chemin =''): string{
        return '/' . ltrim($chemin, "/");
    }
?>