<?php 
    namespace App\Controllers;

    use App\Models\Equipement;
    use App\Models\Pret;

    use App\Core\Controller;    

    class EquipementController{
        public function liste(): void{
            $equipements = Equipement::tous();
            $donnees['equipements'] = $equipements;
            Controller::vue('liste','Liste',$donnees);
        }

        public function detail(int $id): void{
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

            Controller::vue('detail','Détails'.$equipement['designation'],$donnees);
        }
    }
?>