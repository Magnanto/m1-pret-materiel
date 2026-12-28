# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU002605 |
| **Nom et prénom** | RATENONY Magnanto Tolojanahary |
| **Date** | 25/12/2026 |
| **Durée réelle** | 06:36:44 |
| **Dépôt public** | https://github.com/Magnanto/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 28/12/2026 |
| **Système et version de PHP** |  Windows 11, PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☒ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

> Vitesse de travail très lent.
> Difficulté à assimiler.
> Première vision de certaines notions donc toujours un peu perdu à la fin de la session.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 25/12/2026 18:35 | 1 | Configuration routes et correction du parsing des routes| Existance de fonctions, méthodes que je ne connaissais pas| Recherche des fonctions qui sont utiles pour le routages et réalisation de tests pour bien comprendre|
| 25/12/2026 20:12 | 2 | Création de routers pour diriger les pages | Découverte de nouvelles fonctions et méthodes | Regarder dans la documentation, tester les fonctions pour voir leurs comportements|
| 27/12/2026 12:47 | 3 | Migration de l'application | Comprendre la logique derrière l'idée de la migration m'a pris beaucoup de temps | Réalisation de beaucoup de test et pratique d'une réflexion plus longue afin d'éviter d'appeler l'IA et de comprendre ce que je fais avant d'entrer dans le vif du sujet.
| 27/12/2026 18:09 | 4 | Test des requetes http et réctification des erreurs | Aucune difficulté| |
| 27/12/2026 18:15 | 5 | Vérification caractère si on change l'emplacement de la base vers public/| Aucune difficulté| |
| 27/12/2026 19:26 | 6 | Ajout message de réussite lors de la création d'un pret| Utilisation des méthodes transactionnelles avec PHP| Avec l'aide de l'IA, j'ai compris comment ça marche et comment faire|

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant le `rtrim` l'URI est le même que le chemin mais après le `rtrim`, sur le chemin, ça enlève le `/`. Si on met `seance-03/`, tous les dossiers et fichiers dans le dossier seront `seance-03/` visibles alors que si on passe `public/`, il ne voit que les fichiers dans ce dossier et va directement dans le  `index.php`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur `...` dans `$action(...)` signifie que l'argument qui suit `...` est un tableau et les éléments de ce tableau servent comme argument de la fonction. Il faut distinguer 404 et 405 car 404 sert quand le chemin est vraiment inexistante mais 405 est utilisé pour que quand le chemin existe mais on utilise la mauvais méthode(Par exemple POST au lieu de GET). 

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 1 seul fichier est accessible depuis le navigateur. Il contenait la logique métier, le traitement des données, les appels en base, l'affichage.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Mettre les fichiers importants et sensible en privé. Et le controlleur principal en public. 

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | <!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Accueil | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
    <main>
    <h1 class="text-center">Bienvenue dans notre plateforme de prêt de matériel.</h1>
</main>
            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html>| Conforme|
| `GET /equipements/` | <!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Liste | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
        <main>
        <div class=".container-fluid my-4 mx-3">
            <h2>Équipements</h2>
            <form action="/equipements" method="GET">
                <div class="row g-2 mb-3">
                    <div class="col-md-6 col-lg-4">
                        <input type="text" class="form-control" id="equipement_search" placeholder="Rechercher un équipement..." name="q">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" type="submit">Rechercher</button>
                    </div>
                </div>
            </form>
                        <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                                    <tr>
                    <td>CA-007</td>
                    <td>Caméra</td>
                    <td>                        <span class="badge text-bg-danger">
                                            En panne</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/4">Voir</a></td>
                    </tr>
                                    <tr>
                    <td>PC-014</td>
                    <td>Ordinateur portable</td>
                    <td>                        <span class="badge text-bg-success">
                                            Disponible</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/2">Voir</a></td>
                    </tr>
                                    <tr>
                    <td>RP-003</td>
                    <td>Raspberry Pi 4</td>
                    <td>                        <span class="badge text-bg-warning">
                                            Prêté</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/3">Voir</a></td>
                    </tr>
                                    <tr>
                    <td>VP-001</td>
                    <td>Vidéoprojecteur</td>
                    <td>                        <span class="badge text-bg-warning">
                                            Prêté</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/1">Voir</a></td>
                    </tr>
                                </tbody>
            </table>

        </div>
    </main>

            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html>| Conforme|
| `GET /equipements/3?q=x` |<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Détails Raspberry Pi 4 | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
                <main>
                <div>
                    <p><a href="/equipements/" class="mb-3 text-decoration-none theme-inverse underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Retour à la liste</a></p>
                </div>
                                <div class="card">
                <div class="card-body">
                                        <section class="mt-3">
                        <div class="d-flex justify-content-between
                            align-items-center mb-2">
                            <h4 class="card-title mb-0">RP-003 · Raspberry Pi 4</h4>
                                                            <span class="badge text-bg-warning">
                                                            Prêté</span>
                        </div>
                        <!-- <p class="card-text">Salle B12 · acheté en 2023 </p> -->
                                                    <a class="btn btn-primary" href="/prets/nouveau/3">Emprunter</a>
                                            </section>
                    <section class="mt-4">
                        <h5>Historique des prêts</h5>
                                                    <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Tolotra · 2026-12-28                                                                             <form action="/prets/5/retour" method="POST">
                                            <button type="submit" class="btn btn-warning float-end">Enregistrer le retour</a>
                                        </form>
                                                                    </li>
                            </ul>
                                            </section>
                                    </div>
                </div>
            </main>
            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html> | Oui |
| `GET /equipements/999` | Erreur 404: équipement introuvable |Conforme |
| `GET /equipements/abc` | <!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Erreur | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
    <main class="container py-5 text-center">
    <div class="card-body p-5">
        <h1 class="display-4 text-danger">
            404        </h1>
        <h2 class="h4 mb-3">
            Page introuvable        </h2>

        <a href="/" class="btn btn-primary">
            Retour à l'accueil
        </a>
    </div>
</main>
            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html> | Conforme |
| `POST /equipements` | <!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Liste | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
        <main>
        <div class=".container-fluid my-4 mx-3">
            <h2>Équipements</h2>
            <form action="/equipements" method="GET">
                <div class="row g-2 mb-3">
                    <div class="col-md-6 col-lg-4">
                        <input type="text" class="form-control" id="equipement_search" placeholder="Rechercher un équipement..." name="q">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" type="submit">Rechercher</button>
                    </div>
                </div>
            </form>
                        <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                                    <tr>
                    <td>CA-007</td>
                    <td>Caméra</td>
                    <td>                        <span class="badge text-bg-danger">
                                            En panne</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/4">Voir</a></td>
                    </tr>
                                    <tr>
                    <td>PC-014</td>
                    <td>Ordinateur portable</td>
                    <td>                        <span class="badge text-bg-success">
                                            Disponible</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/2">Voir</a></td>
                    </tr>
                                    <tr>
                    <td>RP-003</td>
                    <td>Raspberry Pi 4</td>
                    <td>                        <span class="badge text-bg-warning">
                                            Prêté</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/3">Voir</a></td>
                    </tr>
                                    <tr>
                    <td>VP-001</td>
                    <td>Vidéoprojecteur</td>
                    <td>                        <span class="badge text-bg-warning">
                                            Prêté</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="/equipements/1">Voir</a></td>
                    </tr>
                                </tbody>
            </table>

        </div>
    </main>

            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html>|Conforme |
| `GET /prets/3/retour` |<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Erreur | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
    <main class="container py-5 text-center">
    <div class="card-body p-5">
        <h1 class="display-4 text-danger">
            405        </h1>
        <h2 class="h4 mb-3">
            Méthode non autorisée pour cette adresse.        </h2>

        <a href="/" class="btn btn-primary">
            Retour à l'accueil
        </a>
    </div>
</main>
            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html> | Conforme|
| `POST /prets/3/retour` (prêt déjà rendu) | <!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Erreur | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
    <main class="container py-5 text-center">
    <div class="card-body p-5">
        <h1 class="display-4 text-danger">
            405        </h1>
        <h2 class="h4 mb-3">
            Le matériel Ordinateur portable a déjà été retourné        </h2>

        <a href="/" class="btn btn-primary">
            Retour à l'accueil
        </a>
    </div>
</main>
            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html> | Conforme |
| `GET /index.php` | <!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Erreur | Prêt de matériel</title>
    </head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <body>
        <div class="container mx-3">
            <header>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="/">
                            Prêt de matériel
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Accueil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/equipements">Équipements</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
    <main class="container py-5 text-center">
    <div class="card-body p-5">
        <h1 class="display-4 text-danger">
            404        </h1>
        <h2 class="h4 mb-3">
            Page introuvable        </h2>

        <a href="/" class="btn btn-primary">
            Retour à l'accueil
        </a>
    </div>
</main>
            <footer class="text-center small mt-5 py-3">
                <p>© 2026 ITUniversity</p>
            </footer>
        </div>
    </body>
</html> | Conforme|

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : l'adresse testé est: `http://localhost:8000/pret.sqlite` et j'ai obtenu un fichier `/pret.sqlite` téléchargé automatiquement.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : Sans la base remis, On a un message d'adresse introuvable.
- **Explication du risque** : Mettre la base en public est un grand problème de sécurité car tout le monde peut prendre les données de l'application sans passer par une barrière de sécurité.
- **Règle d'architecture retenue** : Ne mettre que les fichiers qui controlent dans le dossier public.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 01, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes, bloqué sur le deuxième bloc à compléter
- **Prompt envoyé** : Dans PHP, comment faire pour changer le comportement d'un chemin?
- **Réponse retenue (résumé)** : Il m'a donné plusieurs méthodes tel que via .htaccess, via header('Location'), et également via parse_url.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse rejetée. La réponse ne m'a pas montrer ce que je peux faire d'autre avec le parse_url.
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Notion d'autres méthodes de changement de comportement d'URL

### Échange n° 2

- **Partie / niveau** : Partie 01, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes, nouvelle requête après la précédente
- **Prompt envoyé** : Après avoir utiliser un parse_url sur le chemin, qu'est ce que je peux utiliser d'autres?
- **Réponse retenue (résumé)** : Il m'a montré ce que fais parse_url, m'a donné d'autres fonctions PHP, m'a expliqué ce qu'ils font avec des explications et des exemples
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : aucune
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à faire des coupages dans les URL, templacement d'éléments dans uene URL.

### Échange n° 3

- **Partie / niveau** : Partie 01, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : Comment faire pour que quand on crée un PDO, ça ne soit ouvert qu'une seule fois?
- **Réponse retenue (résumé)** : Il m'a dit que je pouvais utiliser les méthodes tel que l'utilisation d'une variable static pour le PDO et de vérifier que la variable est null avant de la créer.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à ne pas créer des nouvelles PDO à chaque fois que l'appelle de la fonction connexion() est faite.

### Échange n° 4

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : Comment ajouter des types dans une url?
- **Réponse retenue (résumé)** : Il m'a donné un tableau des types et de leur correspondance dans un url(regex)
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à mettre des typages dans une url(regex)

### Échange n° 5

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes
- **Prompt envoyé** : Comment appeler une fonction qui gère les routes dans un index PHP?
- **Réponse retenue (résumé)** : Il m'a montré comment intégrer les fichers et appelé la fonction depuis un fichier routes.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à utiliser ma propre fonction de routes pour gérer les action appelé par rapport aux routes tapé.

### Échange n° 6

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 30 minutes
- **Prompt envoyé** : Que veut dire ... dans PHP?
- **Réponse retenue (résumé)** : Il m'a expliqué que ... permets de décomposer un tableau pour que ses éléments deviennent des arguments pour une fonction
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : aucune
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que ... permets d'alimenter les aguments dont une fonction a besoin si ces arguments se trouvent dans un tableau.

### Échange n° 7

- **Partie / niveau** : Partie 03, niveau 02
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : Que fait les fonctions extract(), ob_start(), ob_get_clean()? Donne des exemples concrets.
- **Réponse retenue (résumé)** : Il m'a définit les questions, donner des exemples sur chaque fonction, puis donner un exemple globale ou toutes les fonctions sont utilisées.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : aucune
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à utiliser les fonctions extract(), ob_start(), ob_get_clean()

### Échange n° 8

- **Partie / niveau** : Partie 03, niveau 02
- **Essai seul avant le prompt (durée, résultat)** : 40 minutes
- **Prompt envoyé** : Sur ça comment faire en sorte que si l'un ne réussie pas ou ne réalise pas l'autre? Et comment savoir que les opérations sont réussites ou non?
`if(empty($erreurs)){
            $create = $pdo->prepare("INSERT INTO prets(equipement_id, emprunteur, email, date_sortie, date_retour_prevue,remarques) VALUES(?, ?, ?, ?, ?, ?)");
            $create->execute([$equipement_id,$emprunteur,$email,$date_sortie,$date_retour,$remarques]);
            $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $update->execute([$equipement_id]);
        }`
- **Réponse retenue (résumé)** : Il m'a montré comment faire des transactions avec PHP.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à réaliser des transaction sur PHP.

### Échange n° 9

- **Partie / niveau** : Partie 03, niveau 02
- **Essai seul avant le prompt (durée, résultat)** : 60 minutes
- **Prompt envoyé** : Comment récupérer des valeur générées dans une fonction avec méthode POST qui va etre ensuite rediriger vers une méthode en GET avec les données depuis cette dernière.
- **Réponse retenue (résumé)** : Il m'a dit de créer des sessions PHP où je mets les valeurs des données que je veux passer
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : aucune
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à utiliser les fonctions extract(), ob_start(), ob_get_clean()

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Utilisation de transactionnels dans la base de données. Si les opérations sont un succès, on met un message dans une session et on redirige vers la page liste. Puis dans la page liste, on appelle la session qu'on met dans une variable, puis on l'éteint.
- **Résultat** (captures dans `journal/seance-03/captures/`) : Succès
- **Limites constatées** : Aucune limite

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> le point d'entrée unique est `public/index.php`, il résout le problème de sécurité de l'application, empêche l'ouverture des fichiers .php via le navigateur.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Il est le seul dossier exposé par le serveur car il sert de point d'entrée public de l'application.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient l'adresse entière appelée sur le navigateur. Pour isoler le chemin, on enlève les éléments après le `/` et/ou le `/`.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> Une erreur 404 est un élément, une url introuvable ou introuvable tandis qu'une erreur 405 est le fait qu'on utilise la mauvaise méthode sur l'url.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` n'envoie pas les données, ne les affiche pas. `ob_get_clean()` récupère les données capturé. ça va afficher les éléments capturés.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1. Les fonctions sont globales, il faudrait les mettre dans des classes.
> 2. Le traitement de données est aussi globale, il faut faire des fonctions pour les traitements spécifique et non globaliser.
 
---

## 9. Bilan

- **Une notion maintenant claire** : Utilisation d'actions pour appeler des vue.
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ x ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ x ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ x ] Numéro ETU renseigné en tête de journal
- [ x ] Journal placé dans `journal/seance-03/` du dépôt public
- [ x ] Captures dans `journal/seance-03/captures/`
- [ x ] Sources placées dans `seance-03/`, commits poussés
- [ x ] Tag `seance-03` créé et poussé
