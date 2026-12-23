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


?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>
    <div class=".container mx-3">
        <header>
                <nav class="navbar sm:navbar-expand bg-1 fg-2">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#">Prêt de matériel</a>
                        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon" aria-hidden="true"></span>
                        </button>
                        <dialog class="drawer drawer-end" id="navbarNav" aria-labelledby="navbarNavLabel">
                        <div class="drawer-header">
                            <h5 class="drawer-title" id="navbarNavLabel">Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                        </div>
                        <div class="drawer-body">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="#">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Equipements</a>
                                </li>
                            </ul>
                        </div>
                        </dialog>
                    </div>
                </nav>
            </header>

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

        <footer class="text-center small mt-5 py-3">
            <p>© 2026 ITUniversity</p>
        </footer>
    </div>
</body>
</html> 