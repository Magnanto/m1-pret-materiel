<?php 
    namespace App\Controllers;

    use App\Models\Equipement;
    use App\Models\Pret;
    use Flight; 

    class EquipementController{
        public function liste(): void{
            $recherche = trim((string) (Flight::request()->query->q ?? '')); 
            $equipements = Equipement::tous($recherche);
            $donnees['equipements'] = $equipements;

            afficher('liste', $donnees, 'Liste');
        }

        public function detail(int $id): void{
            $id =(int)$id;

            $equipement = Equipement::trouver($id);
            if(!$equipement){
                erreur("404","Equipement introuvable");
                return;
            }

            $prets = Pret::findByEquipement($equipement['id']);
            
            $succes = $_SESSION['succes'] ?? null;
            unset($_SESSION['succes']);

            $donnees['succes'] = $succes;
            $donnees['equipement'] = $equipement;
            $donnees['prets'] = $prets;

            afficher('detail', $donnees, 'Détails');
        }
    }
?>