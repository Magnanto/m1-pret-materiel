            <main>
                <div>
                    <p><a href="<?=e(url('/equipements/')) ?>" class="mb-3 text-decoration-none theme-inverse underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Retour à la liste</a></p>
                </div>
                <?php if ($succes){ ?>
                    <div class="alert alert-success">
                        <?= e($succes) ?>
                    </div>
                <?php } ?>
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
                        <?php if($equipement['etat']=='Disponible'){ ?>
                            <a class="btn btn-primary" href="<?=e(url('/prets/nouveau/' . $equipement['id'])) ?>">Emprunter</a>
                        <?php }?>
                    </section>
                    <section class="mt-4">
                        <h5>Historique des prêts</h5>
                        <?php foreach($prets as $pret): ?>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= $pret['emprunteur']?> · <?= $pret['date_sortie']?> <?php if(isset($pret['date_retour_effective'])){?><?= ' → ' ?><?= $pret['date_retour_prevue'] ?><?php } ?>
                                    <?php if($pret['date_retour_effective']  == null){ ?>
                                        <form action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="POST">
                                            <button type="submit" class="btn btn-warning float-end">Enregistrer le retour</a>
                                        </form>
                                    <?php } ?>
                                </li>
                            </ul>
                        <?php endforeach; ?>
                    </section>
                    <?php }?>
                </div>
                </div>
            </main>