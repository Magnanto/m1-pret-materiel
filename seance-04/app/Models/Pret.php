<?php 
    namespace App\Models;

    use App\Core\Database;
    use App\Models\Equipement;
    
    class Pret{
        public int $equipement_id;
        public string $emprunteur;
        public string $email;
        public string $date_sortie;
        public string $date_retour_prevue;
        public string $remarques;
        public ?string $equipement_designation = null;

        public function __construct(int $equipement_id, string $emprunteur, string $email, string $date_sortie, string $date_retour_prevue, string $remarques){
            $this->equipement_id = $equipement_id;
            $this->emprunteur = $emprunteur;
            $this->email = $email;
            $this->date_sortie = $date_sortie;
            $this->date_retour_prevue = $date_retour_prevue;
            $this->remarques = $remarques;
        }

        public static function findAll(): array|false{
            $stmt = Database::connexion()->prepare("SELECT * FROM prets");
            $stmt->execute();
            return $stmt->fetchAll();
        }

        public static function findByEquipement(int $equipement_id): array|false{
            $stmt = Database::connexion()->prepare("SELECT * FROM prets WHERE equipement_id = :equipement_id ORDER BY date_sortie ASC");
            $stmt->execute([':equipement_id' => $equipement_id]);
            return $stmt->fetchAll();
        }

        public static function find(int $id): array|false{
            $stmt = Database::connexion()->prepare("SELECT * FROM prets WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        }

        public function valider(): array{
            $erreurs = [];
            if($this->emprunteur == null){
                $erreurs['emprunteur'] = "Le champ emprunteur est obligatoire";
            }
            if($this->email == null){
                $erreurs['email'] = "Le champ email est obligatoire";
            }
            elseif(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
                $erreurs['email'] = "Veuillez mettre un email dans ce champ";
            }
            if($this->equipement_id == null){
                $erreurs['equipement_id'] = "Le champ équipement est obligatoire";
            }
            if($this->date_sortie == null){
                $erreurs['date_sortie'] = "Le champ date de sortie est obligatoire";
            }
            
            if($this->date_retour_prevue == null){
                $erreurs['date_retour'] = "Le champ date de retour est obligatoire";
            }
            $date_sortie = new \Datetime($this->date_sortie);
            $date_retour_prevue = new \Datetime($this->date_retour_prevue);
            
            if($date_retour_prevue < $date_sortie){
                $erreurs['date'] = "La date de retour doit etre antérieur à la date de sortie de l'équipement";
            }
        
            $diff =$date_sortie->diff($date_retour_prevue)->days;
            if($diff > 14){
                $erreur['date'] = "Un pret ne peut dépasser 14 jours";
            }

            return $erreurs;
        }

        public function insert(): bool{
            $create = Database::connexion()->prepare("INSERT INTO prets(equipement_id, emprunteur, email, date_sortie, date_retour_prevue,remarques) VALUES(?, ?, ?, ?, ?, ?)");
            $create->execute([$this->equipement_id,$this->emprunteur,$this->email,$this->date_sortie,$this->date_retour_prevue,$this->remarques]);
            if ($create->rowCount() !== 1) {
                return false;
            }
            return true;
        }


        public static function rendre($pret_id): bool{
            $now = date('Y-m-d');
            $pret = Pret::find($pret_id);
            if(!$pret){
                return false;
            }
            $equipement = Equipement::trouver($pret['equipement_id']);

            if($pret['date_retour_effective']!=null){
                $message = "Le matériel " . $equipement['designation'] . " a déjà été retourné";
                return false;
            }

            $update_date = Database::connexion()->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ?");
            $update_date->execute([$now, $pret_id]);
            
            if(Equipement::mettre_dispo($pret['equipement_id'])){
                return true;
            }
            return false;
        }

        public static function enRetard(): array|false{
            $stmt = Database::connexion()->prepare("SELECT * FROM prets WHERE date_sortie < date('now', '-14 days') AND date_retour_effective is null");

            $stmt->execute();
            $prets = $stmt->fetchAll();
            foreach($prets as $index => $pret){
                $prets[$index]['equipement_designation'] = Equipement::trouver($pret['equipement_id'])['designation'];
            }

            return $prets;
        }
    }
?>