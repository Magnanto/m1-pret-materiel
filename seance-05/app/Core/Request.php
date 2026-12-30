<?php 
    namespace App\Core;

    class Request{
        public static function methode(): string{
            return $_SERVER['REQUEST_METHOD'];
        }

        public static function chemin(): string{
            $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH ?: '/');
            return $chemin === '/' ? '/' : rtrim($chemin, '/');
        }
        public static function get($cle): string{
            $value = $_GET[$cle];
            return trim($value);
        }
        public static function post($cle): string{
            $value = $_POST[$cle];
            return trim($value);
        }
    }
?>