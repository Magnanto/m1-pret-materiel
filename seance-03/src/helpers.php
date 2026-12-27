<?php 
    function chemin_courant(): string{
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH ?: '/');
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }
    
    function erreur(int $code, string $message): void{
        $donnees['code'] = $code;
        $donnees['message'] = $message;
        vue('erreur','Erreur',$donnees);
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