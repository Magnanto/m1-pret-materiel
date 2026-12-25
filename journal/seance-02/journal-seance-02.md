# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU0002605|
| **Nom et prénom** | RATENONY Magnanto Tolojanahary|
| **Date** | 23/12/2026 |
| **Durée réelle** | 2h50 |
| **Dépôt public** | https://github.com/Magnanto/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 00:40 |
| **Système et version de PHP** | Windows 11, PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|08:46 | 1 | Réalisation de la partie 01, complétion des trous et test de l'init.php| Remplissage difficile(oublie de l'utilisation du PDO)| Avec l'aide de l'IA j'ai rafraichie ma mémoire|
|09:07 | 2 |Compétion de liste.php et implémentation fonctionnalité pastille de couleur par état, message si équipement vide | Aucune difficulté rentrontrée| |
|22:26 | 3 | Prise en charge de la page formulaire.php| Pris plus de temps que prévu, vitesse d'avancée très lente sans IA| |
| 23:26| 4 | Mise à jour de la page detail.php| Toujours aussi lent dans l'implémentation des fonctionnalités| |
| 23:46| 5 | Factorisation du header et du footer| Notion de factorisation oubliée| Demander à l'IA de m'expliquer comment ça fonction sur PHP|
| 00:17| 6 | Execution des tests de failles| Je me suis perdu sur le test de faille XSS| J'ai demandé à l'IA de m'aidé|
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence entre le `php init.php`lancer une première fois et une seconde fois est que la première fois ça crée le fichier sqlite mais la deuxième fois elle l'écrase. On ne la versionne pas car elle contient les données et non la structure

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : La différence entre  `<?= ... ?>` et `<?php echo ... ?>` est juste la syntaxe,  `<?= ... ?>` se rapproche plus de l'HTML et est plus facile à utiliser tandis que l'autre utilise echo() qui est une fonction de PHP. On a ajouté `(int)` devant `$eq['id']` car l'id qu'on a besoin doit etre un entier alors que notre `<?= ... ?>` ou `<?php echo ... ?>` rend par défaut des string

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Oui c'est le même

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 44 lignes sont identiques entre mes pages avant la factorisation. La différence entre `include` et `require` est que `include` même si le fichier n'est pas présent ça donne un warning mais continue d'executer le script mais `require` rend une erreur immédiatement en cas d'absence du fichier. C'est fragile de partgaer des variables car le fonctionnement des pages va dépendre des données qu'ils ont besoin.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :  

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $equipements = $pdo->query("SELECT * FROM equipements WHERE designation = '$q')->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : "SELECT * FROM equipements WHERE designation = 'Caméra'; résultat Caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "'1"
- **Correction appliquée** (copiez la ligne de code) :     $q = $_GET['q'];
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation = ?");
    $stmt->execute([$q]);
    $equipements = $stmt->fetchAll();
- **Résultat après correction** : Caméra

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes
- **Prompt envoyé** : Pour une connexion PDO de SQLite, quelles sont les éléments à connaitre, leur signification?
- **Réponse retenue** (résumé) : Il m'a résumé très globalement la connexion et m'a expliquer les CRUD en PDO
- **Réponse rejetée ou modifiée**, avec la raison : Réponse rejeté car elle s'est concentré vers le comment faire des CRUD alors que ce que je voulais comprendre était le fonctionnement de la connexion.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** : 10 minutes
- **Prompt envoyé** : Concentrons nous d'abord sur une connection PDO. Explique moi bien la connexion et quelles sonts les attributs utilisables et leur utilisation.
- **Réponse retenue** : Il m'a bien expliqué comment faire une connexion PDO, quelles sont les attributs et paramètres qu'on peut utiliser.
- **Réponse rejetée ou modifiée** : Réponse validée
- **Vérification effectuée** : 
- **Apprentissage** : Création d'une connexion PDO.

### Échange n° 3

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** : 10 minutes
- **Prompt envoyé** : Comment bien executer une requete PDO?
- **Réponse retenue** : Il m'a bien expliqué comment faire une requête classique, quels sont les attributs utilisables, comment les utiliser, quand les utiliser, avec quoi les utiliser.
- **Réponse rejetée ou modifiée** : Réponse validée
- **Vérification effectuée** : 
- **Apprentissage** : Création de requête PDO.

### Échange n° 4

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : 24 minutes
- **Prompt envoyé** : Explique moi comment faire pour le traitement de données de formulaire en POST avec PHP.
- **Réponse retenue** : Il m'a bien expliqué comment fonctionne le transfert de données en POST, les méthodes de vérification des données.
- **Réponse rejetée ou modifiée** : Réponse validée
- **Vérification effectuée** : 
- **Apprentissage** : Traitement de formulaire et vérification des données du formulaire

### Échange n° 5

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : 62 minutes
- **Prompt envoyé** : Comment faire pour mettre les valeurs saisies dans les formulaires après une requete POST?
- **Réponse retenue** : Il m'a expliqué qu'il fallait créer les champs en vide et les compléter avec les données POST.
- **Réponse rejetée ou modifiée** : Réponse validée
- **Vérification effectuée** : 
- **Apprentissage** : Remplissage de données de champs.

### Échange n° 6

- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt** : 107 minutes
- **Prompt envoyé** : Comment faire en sorte d'afficher un message d'erreur et renvoie le code HTTP 404?
- **Réponse retenue** : Il m'a expliqué qu'il fallait utiliser la fonction PHP `http_response_code()` et ajouter un `exit` pour l'affichage du message.
- **Réponse rejetée ou modifiée** : Réponse validée
- **Vérification effectuée** : 
- **Apprentissage** : Gestion des réponses

### Échange n° 7

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt** : 139 minutes
- **Prompt envoyé** : Comment factoriser des pages, en séparant les headers et les footer tout en les gardant dynamique?
- **Réponse retenue** : Il m'a expliqué comment on sépare les éléments, les appeler dans les pages et ajouter des variables dedans
- **Réponse rejetée ou modifiée** : Réponse validée
- **Vérification effectuée** : 
- **Apprentissage** : Factorisation de code.
*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET sert pour prendre des données via l'URL, par exemple pour les détails d'un pret, on met l'id de l'équipement dans le GET. Le POST sert à géner les données d'un formulaire par exemple un input pour name emplunteur est pris par POST une fois le form valider.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée est plus sûr à utiliser et évite les erreurs

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` convertit les caractère spéciaux en HTML

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que les valeur du POST soient perdu et que l'on ne soumette pas plusieurs fois les données de l'ancien POST

**5. Différence entre `include` et `require`**

> Le script est toujours lu jusqu'à la fin meme si le fichier est inrouvable avec un `include` mais avec un `require` si le fichier est introuvable, il sort directement une erreur

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le non factorisation des codes

---

## 9. Bilan

- **Une notion maintenant claire** : Le traitement GET et POST
- **Une notion encore floue** : Echappé des valeurs
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
