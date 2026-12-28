        <main class="container py-4">
            <h2>Nouveau prêt</h2>
            <form action="<?=e(url('/prets/nouveau')) ?>" method="POST">
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                    </div>
                    <div class="col-auto">
                        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value=<?= e($emprunteur ?? '') ?>>
                    </div>
                </div>
                <?php if(isset($erreurs['emprunteur'])){ ?>
                <div class="row mt-2">
                    <div class="alert alert-danger py-2 mb-2" role="alert">
                        <small><?= $erreurs['emprunteur'] ?></small>
                    </div>
                </div>
                <?php }?>
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="email" class="form-label">E-mail</label>
                    </div>
                    <div class="col-auto">
                        <input type="email" class="form-control" id="email" name="email" value=<?= e($email ?? '') ?>>
                    </div>
                </div>
                <?php if(isset($erreurs['email'])){ ?>
                <div class="row mt-2">
                    <div class="alert alert-danger py-2 mb-2" role="alert">
                        <small><?= $erreurs['email'] ?></small>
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
                <div class="row mt-2">
                    <div class="alert alert-danger py-2 mb-2" role="alert">
                        <small><?= $erreurs['equipement_id'] ?></small>
                    </div>
                </div>
                <?php }?>
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control" id="date_sortie" name="date_sortie" value=<?= e($date_sortie ?? '') ?>>
                    </div>
                <!-- </div> -->
                <!-- <div class="row md-3"> -->
                    <div class="col-auto">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control" id="date_retour" name="date_retour" value=<?= e($date_retour ?? '') ?>>
                    </div>
                </div>
                <?php if(isset($erreurs['date_sortie'])){ ?>
                <div class="row mt-2">
                    <div class="alert alert-danger py-2 mb-2" role="alert">
                        <small><?= $erreurs['date_sortie'] ?></small>
                    </div>
                </div>
                <?php }?>
                <?php if(isset($erreurs['date_retour'])){ ?>
                <div class="row mt-2">
                    <div class="alert alert-danger py-2 mb-2" role="alert">
                        <small><?= $erreurs['date_retour'] ?></small>
                    </div>
                </div>
                <?php }?>
                <?php if(isset($erreurs['date'])){ ?>
                <div class="row mt-2">
                    <div class="alert alert-danger py-2 mb-2" role="alert">
                        <small><?= $erreurs['date'] ?></small>
                    </div>
                </div>
                <?php }?>
                </br>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="remarques" class="form-label">Remarques</label>
                    </div>
                    <div class="col-auto">
                        <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($remarques ?? '') ?></textarea>
                    </div>
                </div>
                </br>
            <button  class="btn-solid" type="submit">Enregistrer le prêt</button>
            </form>

        </main>