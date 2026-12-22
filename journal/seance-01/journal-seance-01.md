# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                                  |
| ------------------------ | ------------------------------------------------ |
| **Numéro ETU**           | ETU003232                                        |
| **Nom et prénom**        | TSIALONINA Herin'Iavo Fitahiana                  |
| **Date**                 | 22/12/2026                                       |
| **Durée réelle**         | 3h                                               |
| **Dépôt public**         | https://github.com/Tsialone/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`         |
| **Dernier commit**       |                                                  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☐   | x   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | x   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | x   | ☐   |
| Grille Bootstrap                  | ☐   | ☐   | ☐   | x   |
| Tests responsive                  | ☐   | ☐   | x   | ☐   |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                        | Difficulté rencontrée                   | Solution trouvée                                      |
| ----- | ------ | ---------------------------------------- | --------------------------------------- | ----------------------------------------------------- |
| 0h05  | 1      | Création du squelette de la page formulaire | Utilisation de `<div>` au lieu de `<main>` | Documentation sur les balises `<div>`, `<main>` et `<footer>` |
| 0h10  | 2      | Création des champs de la page formulaire | Sans                                    | Sans                                                  |
| 0h15  | 3      | Intégration de Bootstrap dans la page formulaire | Responsivité de la navbar en adaptant le menu hamburger selon l'écran | Utilisation de `d-lg-none` sur le bouton et `navbar-expand-lg` pour les écrans larges |
| 0h20  | 4      | Vérification de la responsivité                 | La navbar ne prend pas la largeur maximale                            | Position fixed, `w-100`                                                                 |
| 0h04  | 5      | Création de la page détail                      | Utilisation de card et responsivité                                   | Utilisation de `card`, `card-body` et `w-100`                                           |
| 0h10  | 6      | Ajout du bouton soleil et du dark mode          | Emplacement du bouton qui ne doit pas changer selon la taille de l'écran | Placer le bouton en premier rang après le titre de la navbar                            |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> *meta viewport :* 
>
> -Configurer la zone d'affichage par défaut selon les dimensions de l'appareil.
>
> **séparé thead et tbody* :* 
>
> -Visuellement, c'est satisfaisant.
>
> -Conventionnellement, les parties tête, corps et pied d'un tableau ne doivent imbriquer que tr (ligne) -> td (cellule).

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> *id :* Attribut d'identifiant unique d'une balise dans le document utilisé dans css pour ciblé une balise.
>
> *name :* Attribut nom d'une balise pour définir principalement un champ à remplir dans le document qui sera en suite geter lors d'un requette. **Servira pour PHP**

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : à partir de x979 < lg, et la classe qui commande ce seuil est `nav-expand-lg`.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3 / 1
- **Essai seul avant le prompt** (durée, résultat) : 12 min, je ne savais pas quelle classe ne doit pas être avec laquelle et les résultats que j'attendais ne convenaient pas.
- **Prompt envoyé** : comment utiliser collapse plus nav-expand-lg et un bouton pour collapse les menus
- **Réponse retenue** (résumé) : Exemple de code
- **Réponse rejetée ou modifiée**, avec la raison : Je n'ai pas copié tout le code, mais seulement les classes.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : Il faut quand même essayer seul, mais lorsque cela fait perdre du temps, on doit se documenter pour comprendre quel effet a une classe avec une autre.

### Échange n° 2

- **Partie / niveau** : 6 / 2
- **Essai seul avant le prompt** : 10 min, le bouton soleil saccade dans la navbar
- **Prompt envoyé** : comment fixer la position du bouton soleil
- **Réponse retenue** : Donner un code, et j'ai copié le code
- **Réponse rejetée ou modifiée** : Aucune, ça a bien marché
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message                             | Cause trouvée                                                        | Correction                                                                                     | Comment l'éviter                                                                 |
| ----------------------------------------------- | -------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| Positionner les boutons, `<p>`, `<b>`, etc.     | Même avec `justify` dans flex, ça ne marche pas                      | Utiliser `text-align`                                                                          | Savoir qu'on est dans un `<div>` et que le contenu est de type `<p>`, `<b>`, `<button>` |
| `d-flex` avec centrage vertical qui ne marche pas | Mauvaise prise en compte de la direction du flex                     | Utiliser `align-items` selon la direction opposée et `justify-content` selon la direction égale | Savoir quand utiliser `d-grid`, `d-flex`, `flex-column` ou `row`                 |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                   | Bootstrap | Tailwind |
| ----------------------------------------- | --------- | -------- |
| Nombre de classes sur la page liste       |           |          |
| Lisibilité du HTML                        |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation               |           |          |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> - `<p>` : paragraphe pour texte
> - `<b>` : bold (gras)
> - `<div>` : conteneur HTML pour mettre plusieurs conteneurs ou contenus
> - `<footer>` : bas de page pour mettre la fin d'une page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Cliquer sur le texte du label place automatiquement le curseur dans le champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À ≥ 768 px (donc à 900 px), on applique 6 colonnes ; sinon (à 500 px), on ne met pas de colonne (pleine largeur).

**4. Différence entre `container` et `container-fluid`**

> - `container-fluid` : occupe 100 % de la largeur disponible.
> - `container` : largeur fixe selon la taille de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Bootstrap est toujours recommandé.

**6. Intérêt et coût d'un framework CSS**

> - **Coût** : customisabilité, performance
> - **Intérêt** : convention, rapidité, fiabilité

---

## 7. Bilan

- **Une notion maintenant claire** : Utilisation d'`align` selon la direction de la grille (grid)
- **Une notion encore floue** : null
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : null
- **Part du travail assistée par l'IA** (estimation en %) : 30 % + journal
- **Question à poser en début de séance 2** : null

### Niveau perçu après la séance

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☐   | x   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | x   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☐   | x   |
| Grille Bootstrap                  | ☐   | ☐   | ☐   | x   |
| Tests responsive                  | ☐   | ☐   | x   | ☐   |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
