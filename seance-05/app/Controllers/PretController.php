<?php 
    namespace App\Controllers;

    use Flight;
    use App\Models\Equipement;
    use App\Models\Pret;

    class PretController{
        public function formulaire(?string $equipement_id = null): void{
            $equipement_id = $equipement_id != null ? (int)$equipement_id : null; 

            $equipements = Equipement::tous();
            $donnees['equipements'] = $equipements;
            $donnees['equipement_id'] = $equipement_id;

            afficher('formulaire', $donnees, 'Formulaire');
        }

        public function enregistrer(): void{
            $emprunteur = Flight::request()->data['emprunteur'];
            $email = Flight::request()->data['email'];
            $equipement_id = Flight::request()->data['equipement_id'];
            $date_sortie = Flight::request()->data['date_sortie'];
            $date_retour = Flight::request()->data['date_retour'];
            $remarques = Flight::request()->data['remarques'];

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
                    }
                }
            }
        }

        public function retour(string $id): void{
            $id = (int)$id;

            Pret::rendre($id);

            Flight::redirect('/equipements/'.$pret['equipement_id']);
            
        }

        public function enRetard(): void{
            $prets = Pret::enRetard();
            $donnees['prets'] = $prets;

            afficher('retards', $donnees, 'Prêts en retard');

        }
    }
?>