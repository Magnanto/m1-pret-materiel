<?php 
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = [];
if(!isset($_GET['q'])){
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}
else{
    $q = $_GET['q'];
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation = ?");
    $stmt->execute([$q]);
    $equipements = $stmt->fetchAll();
}

require __DIR__ . '/inc/header.php';
?>
    <main>
        <div class=".container-fluid my-4 mx-3">
            <h2>Équipements</h2>
            <form action="" method="get">
                <div class="row md-3">
                    <div class="col-auto">
                        <input type="text" class="form-control" id="equipement_search" name="q">
                    </div>
                    <button class="btn-solid" type="submit">Rechercher</button>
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
                    <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </main>
<?php 
    require __DIR__ . '/inc/footer.php';
?>
