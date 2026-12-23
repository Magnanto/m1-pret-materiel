<?php 
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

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
        <div class=".container-fluid my-4 mx-3">
            <h2>Équipements</h2>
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

  <footer>
    <p>© 2026 ITUniversity</p>
  </footer>
</body>
</html>
