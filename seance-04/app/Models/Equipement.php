<?php
    namespace App\Models;

    use App\Core\Database;

    class Equipement{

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
                $recherche = "%".$recherche."%";
                $stmt->execute([':designation' => $recherche]);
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

        public static function mettre_prete($equipement_id): bool{
            $update = Database::connexion()->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :equipement_id");
            $update->execute([':equipement_id'=>$equipement_id]);
            if ($update->rowCount() !== 1) {
                return false;
            }
            return true;
        }

        public static function mettre_dispo($equipement_id): bool{
            $update = Database::connexion()->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :equipement_id");
            $update->execute([':equipement_id'=>$equipement_id]);
            if ($update->rowCount() !== 1) {
                return false;
            }
            return true;
        }
    }

?>