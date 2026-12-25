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


    require __DIR__ . '/inc/header.php';
?>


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
<?php 
    require __DIR__ . '/inc/footer.php';
?>