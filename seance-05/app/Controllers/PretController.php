<?php 
    namespace App\Controllers;

    use Flight;
    use App\Models\Equipement;
    use App\Models\Pret;
    use App\Core\Request;
    use App\Core\Controller;

    class PretController{
        public function formulaire(?int $equipement_id = null): void{
            $equipements = Equipement::tous();
            $donnees['equipements'] = $equipements;
            $donnees['equipement_id'] = $equipement_id;

            Flight::render('partials/header',['titre' => 'Formulaire'], 'headerContent');
            Flight::render('formulaire', $donnees, 'contenu');
            Flight::render('partials/footer',[], 'footerContent');
            Flight::render('layout',[]);
            // Controller::vue('formulaire',"Formulaire",$donnees);
        }

        public function enregistrer(): void{
            $emprunteur = Request::post('emprunteur');
            $email = Request::post('email');
            $equipement_id = Request::post('equipement_id');
            $date_sortie = Request::post('date_sortie');
            $date_retour = Request::post('date_retour');
            $remarques = Request::post('remarques');

            $pret = new Pret($equipement_id, $emprunteur, $email, $date_sortie, $date_retour, $remarques);
            $erreurs = $pret->valider();
            $succes = null;

            if(empty($erreurs)){
                $is_pret_inserted = $pret->insert();
                if(!$is_pret_inserted){
                    $erreurs['erreur'] = "L'enregistrement du prêt a échoué.";
                }
                else{
                    $is_equipement_updated = Equipement::mettre_prete($equipement_id);
                    if(!$is_equipement_updated){
                        $erreurs['erreur'] = "La modification de l'équipement a échoué.";
                    }
                    else{
                        $_SESSION['succes'] = "Votre prêt a été enregistré avec succès.";
                        Flight::redirect('/equipements/'.$equipement_id);
                        // Controller::rediriger('/equipements/'.$equipement_id);
                    }
                }
            }
        }

        public function retour(int $id): void{
            Pret::rendre($id);
            // Controller::rediriger('/equipements/'.$pret['equipement_id']);
            Flight::redirect('/equipements/'.$pret['equipement_id']);
            
        }

        public function enRetard(): void{
            $prets = Pret::enRetard();
            $donnees['prets'] = $prets;
            // Controller::vue('retards',"Prêts en retard",$donnees);
            Flight::render('partials/header',['titre' => 'Prêts en retard'], 'headerContent');
            Flight::render('retards',$donnees , 'contenu');
            Flight::render('partials/footer',[], 'footerContent');
            Flight::render('layout',[]);
        }
    }
?>