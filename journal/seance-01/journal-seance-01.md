# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002605 |
| **Nom et prénom** | RATENONY Magnanto Tolojanahary |
| **Date** | 22/12/2026 |
| **Durée réelle** | 03:01:38|
| **Dépôt public** | https://github.com/Magnanto/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |00:59 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:34 | 1 | Squelette `liste.html` complété(10 tous), 3 équipements saisis, validateur W3C non passé(site actuellement indisponible pour cause d'intrusion dans leur site), remplacé par le validateur de www.freeformatter.com| 3 erreurs au validateur: `<meta charset="fr-FR"` est éronné, <head> dans le <body> n'est pas valide, <section> n'est pas la nalise à mettre sur la ligne 11| Renseignement sur ce que la balise <meta charset=""> prend comme argument et pourquoi. Demande à l'IA:"Quelles est la balise comme <head> dans un <body> et quelles sont souvent les balises qui vont avec? Donne moi leur définition et leur utilisations". Il m'a donné plusieurs balise et j'ai compris lesquels utiliser |
|21:18 | 2 | Squelette `formulaire.html`complété(4 trous), teste des labels | Aucune difficulté rencontrée| |
| 23:10| 3 | Refonte de `liste.html`et de `formulaire.html`en utilisant Bootstrap| Difficulté à naviguer et à assimiler le fonctionnement de Bootstrap, savoir quoi utiliser | Lecture méthodique des documentations et test unitaires des notations Bootstrap|
| 23:31 | 4 | Capture d'écran comme demandé| Aucune difficulté rencontrée| |
|23:50 | 5 | Réalisation de la page détail| Je ne savais pas sie je devais utiliser une `table` ou autre chose| J'ai décidé d'utiliser un `card` |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse 1 : `meta viewport` indique au noavigateur mobile comment il doit se comporter. Sans cette balise la navigateur mobile se comportera comme il se comporte sur un écran plus large(un ordinateur)
> Réponse 2 : `thead` et `tbody`doivent être séparer car `thead` est l'en-tête du tableau tandis que `tbody` est le corps. Les deux contenus ne doivent pas être mélanger.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La différence entre `id` et `name`est que l'`id` est le nom unique du champ et le `name`est son nom. 

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie à la largeur 360px. C'est la classe `navbar-expand` qui commande ce seuil. 

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 03, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 10 min
- **Prompt envoyé** :Appuie toi des documentations venant de getbootstrap.com pour m'expliquer comment rendre résponsive un nav bootstrap. Ne génère pas toute la page.
- **Réponse retenue** (résumé) :Choisir le point de rupture: `navbar-expand-lg` par exemple, Comprendre le bouton hamburger `navbar-toggler`, Organiser les liens de navigation: `collapse navbar-collapse`
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page navbar de la documentation puis test avec la page HTML.
- **Apprentissage** (une phrase, avec vos mots) : le `navbar-expand` suivit de la taille par exemple `lg` définit le point de passage vers un humberger.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> <header>: sert d'en-tête à la page, stock les informations de la page tel que le titre, les fichiers css, les meta,...
> <nav>: sert à mettre la barre de navigation de la page
> <fotter>: est le pied de page d'une page
> <article>: est un article autonome qui a un contenu indépendant

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**
 
>  on fait cela pour pouvoir distinguer ces champs pour plutard les réutiliser 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500px, la page s'adapte pour la taille et prend la forme d'un téléphone/tablette, à 900px c'est l'affichage normale

**4. Différence entre `container` et `container-fluid`**

> containter limite la largeur de la page tandis que container-fluid ne la limite pas

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Bootstrap est priorité car elle est du CSS mais en framework

**6. Intérêt et coût d'un framework CSS**

> Gain de temps, moins de code, réutilisation plus facile

---

## 7. Bilan

- **Une notion maintenant claire** : Notion de container, utilisation de Bootstrap moins flou
- **Une notion encore floue** : Bootstrap n'est pas encore intuitif pour moi malgrès mon avancée
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
