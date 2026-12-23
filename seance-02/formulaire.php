<?php 
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $equipement_id = 0;
    if(isset($_GET['equipement'])){
        $equipement_id = $_GET['equipement'];
    }
 
    $emprunteur = '';
    $email = '';
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    if($_SERVER['REQUEST_METHOD']==='POST'){
        $emprunteur = $_POST['emprunteur'];
        $email = $_POST['email'];
        $equipement_id = $_POST['equipement_id'];
        $date_sortie = $_POST['date_sortie'];
        $date_retour = $_POST['date_retour'];
        $remarques = $_POST['remarques'];

        $erreurs = [];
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
            $create = $pdo->prepare("INSERT INTO prets(equipement_id, emprunteur, email, date_sortie, date_retour_prevue,remarques) VALUES(?, ?, ?, ?, ?, ?)");
            $create->execute([$equipement_id,$emprunteur,$email,$date_sortie,$date_retour,$remarques]);

            $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $update->execute([$equipement_id]);

            // header('Location: liste.php');
            // exit;
        }
        
    }
    // $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible'");
    $equipements = $pdo->query("SELECT * FROM equipements");

require __DIR__ . '/inc/header.php';
?>
        <main>
            <h2>Nouveau prêt</h2>
            <form action="#" method="post">
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                    </div>
                    <div class="col-auto">
                        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= $emprunteur ?>">
                    </div>
                </div>
                <?php if(isset($erreurs['emprunteur'])){ ?>
                <div class="row md-6">
                    <div class="col-4 alert alert-danger" role="alert">
                        <p><?= $erreurs['emprunteur'] ?></p>
                    </div>
                </div>
                <?php }?>
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="email" class="form-label">E-mail</label>
                    </div>
                    <div class="col-auto">
                        <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>">
                    </div>
                </div>
                <?php if(isset($erreurs['email'])){ ?>
                <div class="row md-6">
                    <div class="col-4 alert alert-danger" role="alert">
                        <p><?= $erreurs['email'] ?></p>
                    </div>
                </div>
                <?php }?>
                
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="equipement" class="form-label">Équipement</label>
                    </div>
                    <div class="col-auto">
                        <select id="equipement" class="form-control" name="equipement_id">
                            <option value=""></option>
                            <?php foreach($equipements as $eq): ?>
                                <option value="<?= (int)$eq['id'] ?>"
                                <?php if((int)$eq['id'] == (int)$equipement_id){ ?>
                                    <?= 'selected' ?>
                                <?php } else{ ?>
                                    <?= '' ?>
                                <?php } ?>
                                >
                                <?= $eq['designation']?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <?php if(isset($erreurs['equipement_id'])){ ?>
                <div class="row md-6">
                    <div class="col-4 alert alert-danger" role="alert">
                        <p><?= $erreurs['equipement_id'] ?></p>
                    </div>
                </div>
                <?php }?>
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= $date_sortie ?>">
                    </div>
                <!-- </div> -->
                <!-- <div class="row md-3"> -->
                    <div class="col-auto">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= $date_retour ?>">
                    </div>
                </div>
                <?php if(isset($erreurs['date_sortie'])){ ?>
                <div class="row md-6">
                    <div class="col-4 alert alert-danger" role="alert">
                        <p><?= $erreurs['date_sortie'] ?></p>
                    </div>
                </div>
                <?php }?>
                <?php if(isset($erreurs['date_retour'])){ ?>
                <div class="row md-6">
                    <div class="col-4 alert alert-danger" role="alert">
                        <p><?= $erreurs['date_retour'] ?></p>
                    </div>
                </div>
                <?php }?>
                <?php if(isset($erreurs['date'])){ ?>
                <div class="row md-6">
                    <div class="col-4 alert alert-danger" role="alert">
                        <p><?= $erreurs['date'] ?></p>
                    </div>
                </div>
                <?php }?>
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="remarques" class="form-label">Remarques</label>
                    </div>
                    <div class="col-auto">
                        <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= $remarques ?></textarea>
                    </div>
                </div>
                </br>
            <button  class="btn-solid" type="submit">Enregistrer le prêt</button>
            </form>

        </main>

<?php 
    require __DIR__ . '/inc/footer.php';
?>