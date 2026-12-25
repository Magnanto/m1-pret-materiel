<?php 
    function chemin_courant(): string{
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH ?: '/');
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }
    function erreur(int $code, $message): void{
        echo("Code: ". $code . "\n");
        echo("Message: " . $message . "\n" . "\n");
    }
?>