<?php 
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $equipement_id = 0;
    if(isset($_GET['id'])){
        $equipement_id = $_GET['id'];
    }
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
                <div>
                    <p><a href="#" class="mb-3 text-decoration-none theme-inverse underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Retour à la liste</a></p>
                </div>
                <div class="card">
                <div class="card-body">
                    <?php if($equipement){ ?>
                    <section class="mt-3">
                        <div class="d-flex justify-content-between
                            align-items-center mb-2">
                            <h4 class="card-title mb-0"><?= $equipement['reference'] ?> · <?= $equipement['designation'] ?></h4>
                            <?php if($equipement['etat']=="Disponible"){ ?>
                                <span class="badge text-bg-success">
                            <?php }
                            elseif($equipement['etat']=="Prêté"){ ?>
                                <span class="badge text-bg-warning">
                            <?php }
                            elseif($equipement['etat']=="En panne"){ ?>
                                <span class="badge text-bg-danger">
                            <?php } ?>
                                <?= e($equipement['etat']) ?></span>
                        </div>
                        <!-- <p class="card-text">Salle B12 · acheté en 2023 </p> -->
                        <?php if($equipement['etat']=='Prêté'){ ?>
                            <a class="btn-primary" href="formulaire.php?equipement=<?= (int)$equipement['id'] ?>">Emprunter</a>
                        <?php }?>
                    </section>
                    <section class="mt-4">
                        <h5>Historique des prêts</h5>
                                <?php foreach($prets as $pret): ?>
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <?= $pret['emprunteur']?> · <?= $pret['date_sortie']?> <?php if(isset($pret['date_retour_prevue'])){?><?= ' → ' ?><?= $pret['date_retour_prevue'] ?><?php } ?>
                                    </li>
                                </ul>
                                <?php endforeach; ?>
                    </section>
                    <?php }?>
                </div>
                </div>
            </main>

        <footer class="text-center small mt-5 py-3">
            <p>© 2026 ITUniversity</p>
        </footer>
    </div>
</body>
</html> 