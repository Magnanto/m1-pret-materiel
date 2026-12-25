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
    <div class="container mx-3">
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
                                    <a class="nav-link" href="<?= e(url('/'))?>">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?= e(url('/equipements'))?>">Equipements</a>
                                </li>
                            </ul>
                        </div>
                        </dialog>
                    </div>
                </nav>
            </header>