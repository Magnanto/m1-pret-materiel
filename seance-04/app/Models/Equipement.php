<?php
    namespace App\Models;

    use App\Core\Database;

    class Equipements{
        public static function trouver(int $id): array|false{
            $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        }
        
        public static function tous(string $recherche = ''): array|false{
            $sql = "SELECT * FROM equipements";
            if($recherche != ''){
                $sql = $sql . ' WHERE designation LIKE :designation'; 
            }
            $stmt = Database::connexion()->prepare($sql);
            if($recherche != ''){
                $stmt->execute([':designation' => $designation]);
            }
            else{
                $stmt->execute();
            }
            return $stmt->fetchAll();
        }

        public static function disponibles(): array{
            $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = 'Disponible'");
            $stmt->execute();
            return $stmt->fetchAll();
        }

        public static function est_disponible(int $id): bool{
            $stmt = Database::connexion()->prepare("SELECT etat FROM equipements WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $equipement_etat = $stmt->fetchColumn();
            if(!$equipement_etat){
                return false;
            }
            return $equipement_etat === 'Disponible';
        }

        public static function decompte(): array{
            $stmt = Database::connexion()->prepare("SELECT etat, COUNT(*) AS compte FROM equipements GROUP BY etat");
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

?>