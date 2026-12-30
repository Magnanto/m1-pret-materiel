<?php 
    namespace App\Controllers;

    use App\Models\Equipement;
    use App\Models\Pret;
    use Flight;
    use App\Core\Controller;    

    class EquipementController{
        public function liste(): void{
            $recherche = trim((string) (Flight::request()->query->q ?? '')); 
            $equipements = Equipement::tous($recherche);
            $donnees['equipements'] = $equipements;

            Flight::render('partials/header',['titre' => 'Liste'], 'headerContent');
            Flight::render('liste', $donnees, 'contenu');
            Flight::render('partials/footer',[], 'footerContent');
            Flight::render('layout',[]);
            // Controller::vue('liste','Liste',$donnees);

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

            Flight::render('partials/header',['titre' => 'Détails'], 'headerContent');
            Flight::render('details', $donnees, 'contenu');
            Flight::render('partials/footer',[], 'footerContent');
            Flight::render('layout',[]);

            // Controller::vue('detail','Détails'.$equipement['designation'],$donnees);
        }
    }
?>