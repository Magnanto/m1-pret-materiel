<?php
    require_once dirname(__DIR__) . "/src/db.php";
    require_once dirname(__DIR__) . "/src/helpers.php";
    function action_accueil(): void{
        vue('accueil', "Accueil", []);
    }

    function action_liste(): void{
        $pdo = connecter();
        if(!isset($_GET['q'])){
            $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        }
        else{
            $q = $_GET['q'];
            $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation = ?");
            $stmt->execute([$q]);
            $equipements = $stmt->fetchAll();
        }

        

        $donnees['equipements'] = $equipements;
        

        vue("liste","Liste", $donnees);
    }

    function action_detail($equipement_id): void{
        $pdo = connecter();
        $stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
        $stmt->execute([$equipement_id]);
        $equipement = $stmt->fetch(); 

        if(!$equipement){
            http_response_code(404);
            exit("Erreur 404: équipement introuvable");
        }

        $stmt = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie ASC");
        $stmt->execute([$equipement_id]);
        $prets = $stmt->fetchAll(); 

        $succes = $_SESSION['succes'] ?? null;
        unset($_SESSION['succes']);
        $donnees['succes'] = $succes;

        $donnees['equipement'] = $equipement;
        $donnees['prets'] = $prets;

        vue('detail',"Détails ". $equipement['designation'],$donnees);
    }

    function action_formulaire(?int $equipement_id = null): void{
        $pdo = connecter();
        $equipements = $pdo->query("SELECT * FROM equipements")->fetchAll();
         
        $donnees['equipements'] = $equipements;
        $donnees['equipement_id'] = $equipement_id;
        vue('formulaire',"Formulaire",$donnees);
    }

    function action_enregistrer(): void
    {
        $pdo = connecter();

        $emprunteur = $_POST['emprunteur'] ?? '';
        $email = $_POST['email'] ?? '';
        $equipement_id = $_POST['equipement_id'] ?? '';
        $date_sortie = $_POST['date_sortie'] ?? '';
        $date_retour = $_POST['date_retour'] ?? '';
        $remarques = $_POST['remarques'] ?? '';

        $erreurs = [];
        $succes = null;
        if($emprunteur == null){
            $erreurs['emprunteur'] = "Le champ emprunteur est obligatoire";
        }
        if($email == null){
            $erreurs['email'] = "Le champ email est obligatoire";
        }
        elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $erreurs['email'] = "Veuillez mettre un email dans ce champ";
        }
        if($equipement_id == null){
            $erreurs['equipement_id'] = "Le champ équipement est obligatoire";
        }
        if($date_sortie == null){
            $erreurs['date_sortie'] = "Le champ date de sortie est obligatoire";
        }
        if($date_retour == null){
            $erreurs['date_retour'] = "Le champ date de retour est obligatoire";
        }
        if($date_retour < $date_sortie){
            $erreurs['date'] = "La date de retour doit etre antérieur à la date de sortie de l'équipement";
        }

        if(empty($erreurs)){
            try{
                $pdo->beginTransaction();

                $create = $pdo->prepare("INSERT INTO prets(equipement_id, emprunteur, email, date_sortie, date_retour_prevue,remarques) VALUES(?, ?, ?, ?, ?, ?)");
                $create->execute([$equipement_id,$emprunteur,$email,$date_sortie,$date_retour,$remarques]);
                if ($create->rowCount() !== 1) {
                    throw new RuntimeException("L'enregistrement du prêt a échoué.");
                }
                $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
                $update->execute([$equipement_id]);
                if ($update->rowCount() !== 1) {
                    throw new RuntimeException("La modification de l'équipement a échoué.");
                }
                $pdo->commit();
                $_SESSION['succes'] = "Votre prêt a été enregistré avec succès.";
                rediriger('/equipements/'.$equipement_id);
            }
            catch (Throwable $e){
                if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }   
                $erreurs['database'] = "Une erreur est survenue lors de l'enregistrement.";
            }
        }

        $equipements = $pdo->query("SELECT * FROM equipements")->fetchAll();
        
        $donnees['emprunteur']=$emprunteur;
        $donnees['email']=$email;
        $donnees['equipement_id']=$equipement_id;
        $donnees['date_sortie']=$date_sortie;
        $donnees['date_retour']=$date_retour;
        $donnees['remarques']=$remarques;
        $donnees['equipements'] = $equipements;
        $donnees['erreurs'] = $erreurs;
        
        vue('formulaire',"Formulaire",$donnees);
    }

    function action_retour(int $id): void
    {
        $pdo = connecter();

        $now = date('Y-m-d');
        
        $stmt = $pdo->prepare('SELECT * FROM  prets WHERE id = ?');
        $stmt->execute([$id]);
        $pret = $stmt->fetch();
        if(!$pret){
            erreur(404,"Le prêt demandé est introuvable.");
            return;
        }
       $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
       $stmt->execute([$pret['equipement_id']]);
       $equipement = $stmt->fetch();

        if($pret['date_retour_effective']!=null){
            $message = "Le matériel " . $equipement['designation'] . " a déjà été retourné";
            erreur(405,$message);
        }

        $update_date = $pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ?");
        $update_date->execute([$now, $id]);

        $update_etat = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $update_etat->execute([$pret['equipement_id']]);

        rediriger('/equipements/'.$pret['equipement_id']);
    }