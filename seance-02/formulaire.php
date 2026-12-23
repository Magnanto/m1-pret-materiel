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
                        <input type="text" class="form-control" id="emprunteur" name="username" required>
                    </div>
                </div>

                <div class="row md-3">
                    <div class="col-auto">
                        <label for="email" class="form-label">E-mail</label>
                    </div>
                    <div class="col-auto">
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="equipement" class="form-label">Équipement</label>
                    </div>
                    <div class="col-auto">
                        <select id="equipement" class="form-control" name="equipement">
                            <option value="VP-001">Vidéoprojecteur</option>
                            <option value="GE-001">Groupe électrogène</option>
                            <option value="MT-001">Magnétoscope</option>
                            <option value="LM-001">Lecteur multimédia</option>
                        </select>
                    </div>
                </div>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                    </div>
                <!-- </div> -->
                <!-- <div class="row md-3"> -->
                    <div class="col-auto">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                    </div>
                </div>
                <div class="row md-3">
                    <div class="col-auto">
                        <label for="remarques" class="form-label">Remarques</label>
                    </div>
                    <div class="col-auto">
                        <textarea id="remarques" class="form-control" name="remarques" rows="3"></textarea>
                    </div>
                </div>
            <button  class="btn-solid" type="submit">Enregistrer le prêt</button>
            </form>

        </main>

        <footer class="text-center small mt-5 py-3">
            <p>© 2026 ITUniversity</p>
        </footer>
    </div>
</body>
</html> 