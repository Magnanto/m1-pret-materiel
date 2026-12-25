    <main>
        <div class=".container-fluid my-4 mx-3">
            <h2>Équipements</h2>
            <form action="<?= e(url('equipements')) ?>" method="GET">
                <div class="row g-2 mb-3">
                    <div class="col-md-6 col-lg-4">
                        <input type="text" class="form-control" id="equipement_search" placeholder="Rechercher un équipement..." name="q">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" type="submit">Rechercher</button>
                    </div>
                </div>
            </form>
            <?php if(count($equipements) == 0){ ?>
                <div class="alert theme-warning" role="alert">
                    <p>Aucun équipement</p>
                </div>
            <?php }
                ?>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td><?php if($eq['etat']=="Disponible"){ ?>
                        <span class="badge text-bg-success">
                    <?php }
                    elseif($eq['etat']=="Prêté"){ ?>
                        <span class="badge text-bg-warning">
                    <?php }
                    elseif($eq['etat']=="En panne"){ ?>
                        <span class="badge text-bg-danger">
                    <?php } ?>
                        <?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?=e(url('/equipements/' . (int)$eq['id'])) ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            
        </div>
    </main>
