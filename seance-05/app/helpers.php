<?php
    function e(string $texte): string{
        return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
    }
    function url(string $chemin =''): string{
        return '/' . ltrim($chemin, "/");
    }

    function afficher($gabarit, $donnees, $titre): void{
        Flight::render('partials/header',['titre' => $titre], 'headerContent');
        Flight::render($gabarit, $donnees, 'contenu');
        Flight::render('partials/footer',[], 'footerContent');
        Flight::render('layout',[]);
    }

    function erreur($code, $message): void{
        http_response_code($code);
        $donnees['code'] = $code;
        $donnees['message'] = $message;

        afficher('erreur',$donnees,'Erreur '.$code);
        
        exit;
    }
?>