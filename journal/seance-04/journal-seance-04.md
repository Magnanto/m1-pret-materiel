# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU002605 |
| **Nom et prénom** | RATENONY Magnanto Tolojanahary |
| **Date** | 28/12/2026 |
| **Durée réelle** | 06:48:23 |
| **Dépôt public** | `https://github.com/Magnanto/m1-pret-materiel.git` |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 29/12/2026 06:48:23 |
| **Système et version de PHP** | Windows 11, PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☒ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
> Séparation des modèles, vues et controlleurs, séparation métier et affichage, création modèle spécifique et non globaliser les variables.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|28/12/2026 14:14 | 1 | Création des classes `Database.php` et `Equipement.php` et remplissage de ces derniers| aucune | |
| 28/12/2026 19:43 | 2 | Création de chargeur automatique| Compréhension du concepte de chargeur automatique | Documentation et demande à l'IA pour l'assistance à la compréhension |
| 29/12/2026 07:55 | 3 | Mise en place de l'infrastructure MVC de notre projet, compétion des models, vues, controlleurs | Difficulté dans la création et compréhension de la logique derrière le Request, Router, Controller| Réalisation de plusieurs test et aide niveau documentation sans donnée des codes complets à l'IA|
| 29/12/2026 11:54 | 4 | Création de fichier test | Je n'ai jamais créé de script PHP comme tel avant donc je venais d'apprendre de nouvelles notions| Appuie sur les documentations et l'IA |
|29/12/2026 12:20 | 5 | Comparaison application de modification entre la séance 04 et la séance 02 | Auncune difficulté| |
| 29/12/2026 18:52 | 6 | Mise en place fonctionnalité pret en retard| Aucune difficulté| |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` signifie que lors de l'appel de la fonction, on a pas besoin de déclarer la classe. 
> La connexion est conservée dans une propriété statique pour éviter de faire plusieurs appels inutiles et garder la même connexion. 
> `self::` pour accèder les attributs et fonctions static dans une classe mais `$this->` est pour les attibuts et fonctions non static d'une classe.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : Il appelle la fonction du chargeur quand il veut accèder à une classe dans `App\`.
> Si le nom du fichier ne correspond pas au nom de la classe nous obtenons une erreur: la classe est introuvable.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode `erreur()` du controlleur de base est publique car elle  est utilisée par tous les controlleurs et models pour la gestion des erreurs. 
> En regroupant la validation dans le modèle, on gagne en espace et on évite les répétitions de code.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les vues car les tests ne passent pas par le navigateur donc on n'a pas d'aperçu HTML, les routeurs et controlleurs parce qu'on passe directement par les méthodes des modèles.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Un seul fichier: le modèle Pret(la fonction valider()). L'effort est minim comparer à avant.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 1 | |
| `grep -rn "Database" app/Controllers app/Views` | Aucun affichage | Oui |
| `grep -rnE "echo|<html|<div" app/Models` |Aucun affichage | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucun affichage| Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Oui | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : Effectué
- **Même modification dans la séance 2 : fichiers concernés** :
- **Conclusion sur la séparation des responsabilités** : La séparation des responsabilité facilite et rend plus rapide la modification de code.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : Que fait un autoload?
- **Réponse retenue (résumé)** : Il m'a expliqué qu'un autoload sert à charger les classes PHP et donc d'éviter de mettre les require partout.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : Documentation
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris l'utilité des autoload.

### Échange n° 2

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes
- **Prompt envoyé** : Comment faire un script simple sur php? Un appel de modèle.
- **Réponse retenue (résumé)** : Il m'a montré comment remplir le fichier de test PHP et comment l'afficher.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : Création et appel de fichier de test.

### Échange n° 3

- **Partie / niveau** : Partie 02, niveau 01
- **Essai seul avant le prompt (durée, résultat)** : 1 heure 1 minute
- **Prompt envoyé** : J'ai déjà fait cette fonction là:
public static function repartir(): void{
            $methode = Request::methode();
            $chemin = Request::chemin();

            $chemin_connu = false;

            foreach($routes as [$methode_route, $motif, $action]){
                if(preg_match($motif, $chemin, $trouve) !== 1){
                    continue;
                }
                $chemin_connu = true;

                if($methode_route !== $methode){
                    continue;
                }

                array_shift($trouve);

                [$classe, $methode] = $action;

                $model = new $classe();
                $valeur = $mode::$methode(...array_map('intval',$trouve));

                return;
            }
            
            if($chemin_connu){
                erreur(405,"Méthode non autorisée pour cette adresse.");
            }
            else{
                erreur(404,"Page introuvable");
            }
        }
Mais je ne comprends vraiment pas comment on va entreprendre après pour l'appel de controller après. Est ce que le fait que j'ai appelé la méthode dans le model est correct avant tout?

- **Réponse retenue (résumé)** : Il a dissipé la confusion dans mon raisonnement: que fais le router, le controller et le model
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : Création et appel de fichier de test.
*(Dupliquez le bloc autant de fois que nécessaire.)*

### Échange n° 4

- **Partie / niveau** : Partie 06, niveau 03
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes
- **Prompt envoyé** : Comment transfomer un string en date?
- **Réponse retenue (résumé)** : Il m'a dit de crée une date avec la class Datetime de PHP.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à créer des Date à partir de string avec PHP

### Échange n° 5

- **Partie / niveau** : Partie 06, niveau 03
- **Essai seul avant le prompt (durée, résultat)** : 30 minutes
- **Prompt envoyé** : Comment faire pour faire un calcul de date avec sql.
- **Réponse retenue (résumé)** : Il m'a montré des fonctions sql, ce qu'ils font, comment les utiliser, et des exemples.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse approuvée
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à utiliser des fonctions de date dans sql.
---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout fonction enRetard() qui prend les prets avec date de sortie supérieur à date actuel + 1' jours et date de retour effective non renseigné.
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : Aucune

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle sert pour executer des requetes et rassembler des données. La vue sert à afficher les données. Un controlleur sert à prendre les données depuis les modèles, les traiter et rediriger vers la page demandée ou vers une page d'erreur.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> le modèle ne dépend ni de la vue ni du controlleur, la vue dépend du controlleur, le controlleur dépend des vues.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Un chargeur automatique permet d'éviter d'écrire des depends ou des require partout dans les classes. Associer une classe à un fichier permet l'utilisation de la classe partout dans d'autre modeles.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Pour ne pas modifier les données déjà dans la base et voir quelles sont les erreurs dans les méthodes.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static` est appellable sans déclarer la classe. ex: la méthode `enRetard()` dans `Pret.php` qu'on peut appeler en faisons `Pret::enRetard()`.
> Une méthode d'instance est appellable uniquement après déclaration d'une instance de la classe. ex: la méthode insert() dans Pret.php. On doit déclare $pret = new Pret() puis $pret->insert();

**6. Deux limites de ce MVC fait maison**

>

---

## 9. Bilan

- **Une notion maintenant claire** : Création de test et fichier temporaire.
- **Une notion encore floue** : chargement automatique
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : autoload.php
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Redirection vers une vue.
  2. Gestion d'erreur
  3. Répartion de chemin
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ x ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ x ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ x ] Numéro ETU renseigné en tête de journal
- [ x ] Journal placé dans `journal/seance-04/` du dépôt public
- [ x ] Captures dans `journal/seance-04/captures/`
- [ x ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
