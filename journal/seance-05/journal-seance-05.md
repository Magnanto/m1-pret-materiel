# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002605 |
| **Nom et prénom** | RATENONY Magnanto Tolojanahary |
| **Date** | 30/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |  |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | Windows 11, PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
1. Redirection vers une vue.
2. Gestion d'erreur
3. Répartion de chemin
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 30/12/2026 22:18 | 1 | Migration routes, controllers, autoload vers Fight | Problème dans l'ancien code et présence erreur silencieuse | Documentation sur l'affichage d'erreur, test |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` sert à voir les versions des dépendances installées et on le versionne pour que quand on execute `composer install`, composer sait quelle version de chaque dépendance il faut installer. La différence entre `composer install` et `composer update` est que le `composer install` installe les dépendances et crée un fichier compose.lock, si le `compose.lock` existe, la prochaine fois qu'il l'execute les dépendances à installer prendrons les versions dans le fichier sinon il crée un `compose.lock`; un `composer update` cherche les dernières versions des dépendances compatible avec l'application et recrée un `compose.lock` avec ces versions des dépendances.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée automatiquement l'objet contrôleur. Quand le paramètre est `int $id` il y a une erreur car fight utilise string et non id. Voici l'erreur affichée `($id) must be of type int, string given`

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/2` | | |
| `GET /equipements/abc` | | |
| `GET /equipements/999` | | |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 01:15:00
- **Prompt envoyé** : Comment faire pour faire une mise en page avec Flight sachant que j'ai un fichier header et footer.
- **Réponse retenue (résumé)** : Utilisation de fonctions de rendu Flight 
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : Utilisation de mise en page avec Flight

### Échange n° 2

- **Partie / niveau** : Partie 03, niveau 02
- **Essai seul avant le prompt (durée, résultat)** : 00:15:00
- **Prompt envoyé** : J'ai un lien qui envoie des paramètres de type entier dans mon controller, j'utilise Flight pour les routing et actuellement la fonction qui réceptionne les paramètres prend également un string pourtant quand j'essaie d'accéder au lien ça me donne une erreur comme quoi le type des données est un string. Pourquoi?
- **Réponse retenue (résumé)** : Flight récupère les paramètres sous forme de string donc il faut modifier la fonction pour recevoir un string et le transformer en int après. Mais dans les routes on met les restriction de type afin de garder ces restrictions.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : Utilisation de lien avec Flight.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
