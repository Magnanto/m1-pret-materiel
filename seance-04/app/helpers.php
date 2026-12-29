<?php
    function e(string $texte): string{
        return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
    }
    function url(string $chemin =''): string{
        return '/' . ltrim($chemin, "/");
    }
?>