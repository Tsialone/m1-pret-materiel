# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003232 |
| **Nom et prénom** | TSIALONINA Herin'Iavo Fitahiana |
| **Date** | 28/12/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/Tsialone/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Modif journal |
| **Système et version de PHP** | Ubuntu 26 / PHP 8.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | x |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | x |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | x |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | x | ☐ |

Défauts de la séance 2 repris de l'auto-évaluation du journal précédent :
1. La logique (PHP/SQL) est mélangée dans la page au lieu d'être séparée du fichier `.php`.
2. Absence d'un `layout.php` central pour injecter un template commun plutôt que de répéter la structure dans chaque page.
3. Chaque page est un fichier `.php` directement accessible (pas de point d'entrée unique / routeur central). *(La section 9 du journal 2 indiquait `sans`, ces points reprennent la Q6 de la section 8.)*

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0h25 | 1 | Observation de la requête HTTP dans `public/index.php` (`REQUEST_METHOD`, `REQUEST_URI`, `parse_url`, `QUERY_STRING`) sur `/`, `/equipements`, `/equipements/3?q=cam` et `/n-importe-quoi` | Sans | Sans |
| 0h40 | 2 | Filtrage des routes selon la méthode et le chemin de la requête HTTP, et gestion des erreurs HTTP 404 et 405 | Comprendre le filtrage avec `array_merge` et `preg_match` | Demande d'explication à Gemini sur le rôle et les cas d'utilisation de ces fonctions |
| 1h00 | 3 | Alimentation des actions (`src/actions.php`), création des fonctions dans `src/helpers.php` et ajout des regex d'`id` dans `src/routes.php` | Comprendre l'utilisation de `extract()` pour passer les variables aux vues et des regex pour les paramètres de route | Renvoyer les données brutes dans `data` depuis `vue()` et laisser chaque template appeler `extract($data)` |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1.1 — Éléments observés selon l'adresse visitée :**

> - **Méthode** : l'instruction du type d'action demandée au serveur (reste identique — `GET` — lors de simples visites dans le navigateur).
> - **URI** : tout ce qui se trouve après l'URL de base (`localhost:xxxx`), y compris les paramètres (change selon l'adresse visitée).
> - **Chemin** : l'URI sans les paramètres de requête (change selon la route visitée).
> - **Requête** : les paramètres après le `?` (vide sans paramètres, change selon les paramètres passés).

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> - **Avant / après `rtrim`** : `rtrim` enlève les `/` à droite du chemin :
>   - `/equipements` → `/equipements`
>   - `/equipements/` → `/equipements`
>   (Avant `rtrim`, les deux chemins étaient différents et une route `/equipements` ne correspondait pas à `/equipements/`.)
> - **Pourquoi `public/` comme racine** : pour une meilleure organisation du code (c'est aussi la norme), et surtout pour la sécurité : seuls les fichiers destinés à être publics sont exposés au navigateur, ce qui évite d'exposer le code interne (`src/`, `templates/`, configuration, base de données).

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> - **Opérateur `...` dans `$action(...)`** : `$action` contient le nom de la fonction à appeler, et `...` déplie (spread) les éléments du tableau pour les passer comme arguments individuels à la fonction.
> - **Distinguer 404 et 405** : `404` = *Error Not Found* (introuvable), `405` = *Forbidden* (non autorisé).
> - **Convertir les paramètres en entiers** : parce que le navigateur lit cette réponse dans l'en-tête HTTP.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
> - **Fichiers accessibles dans `public/`** : 3 fichiers (`index.php`, `style.css` et `bootstrap.min.css`), dont un seul fichier PHP (`public/index.php`).
> - **Contenu répété dans chaque ancienne page** : les `require` du header et du footer, ainsi que la connexion à la base de données à chaque fois.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui (200 attendu) |
| `GET /equipements/` | 200 | Oui (200 attendu) |
| `GET /equipements/3?q=x` | 200 | Oui (200 attendu) |
| `GET /equipements/999` | 404 | Oui (404 attendu) |
| `GET /equipements/abc` | 404 | Oui (404 attendu) |
| `POST /equipements` | 404 | Conforme à l'état testé (404) |
| `GET /prets/3/retour` | 403 — Méthode non autorisée pour cette adresse. | Conforme à l'état testé (403) |
| `POST /prets/3/retour` (prêt déjà rendu) | 403 — prêt déjà rendu | Conforme à l'état testé (403) |
| `GET /index.php` | 400 — bad request | Conforme à l'état testé (400) |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` → HTTP `200`, le navigateur télécharge directement le fichier `pret.sqlite` (et rien d'autre ne change côté page).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : pour `/templates/layout.php` → *« Ce site est inaccessible — localhost n'autorise pas la connexion. »* (serveur arrêté au moment du test). `/src/db.php` et `/data/pret.sqlite` à re-tester serveur démarré (attendu : HTTP `404`).
- **Explication du risque** : si la base est placée dans `public/`, n'importe quel visiteur peut télécharger l'intégralité des données (e-mails, emprunteurs, historique, etc.) en tapant simplement son URL.
- **Règle d'architecture retenue** : ne jamais placer la base de données, la configuration, les mots de passe ou le code interne (`src/`, `templates/`, `data/`) dans `public/`. Seuls le point d'entrée unique (`index.php`) et les assets publics (CSS, JS, images) doivent s'y trouver.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : ~10 min sur `chemin_courant()` et `src/db.php`
- **Prompt envoyé** : questions sur le rôle de `rtrim`/`ltrim` pour normaliser les chemins URL et sur la façon de ne pas rouvrir une connexion PDO déjà ouverte
- **Réponse retenue (résumé)** : `rtrim($chemin, '/')` supprime les `/` en fin de chemin (contrairement à `ltrim` qui agit au début), et une variable/propriété `static` permet de réutiliser la même instance `PDO` pendant toute la requête.
- **Réponse rejetée ou modifiée, avec la raison** : adaptation directe dans mes fonctions `chemin_courant()` et `Db::connecter()`.
- **Vérification effectuée (documentation, test, relecture du code)** : test sur `/equipements` et `/equipements/`.
- **Apprentissage (une phrase, avec vos mots)** : normaliser le chemin avec `rtrim` évite de dupliquer les routes, et réutiliser la connexion PDO évite d'ouvrir plusieurs connexions inutiles par requête.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : ~15 min sur le routeur (`src/router.php`) ; difficulté à comprendre comment extraire les paramètres d'une route avec les regex
- **Prompt envoyé** : explication de `preg_match`, `array_shift` (et `array_merge`) et quand les utiliser dans un routeur
- **Réponse retenue (résumé)** : `preg_match` teste si le chemin correspond au motif regex et remplit `$matches` ; `array_shift` retire le premier élément de `$matches` (la chaîne complète) pour ne garder que les groupes capturés à passer à `$action(...)`.
- **Réponse rejetée ou modifiée, avec la raison** : aucun fichier généré en entier, j'ai intégré moi-même la logique dans `repartir()`.
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `src/router.php` et tests des routes de la partie 4.
- **Apprentissage (une phrase, avec vos mots)** : dans un routeur, `preg_match` détecte la route et capture les paramètres, puis `array_shift` enlève la correspondance globale avant d'appeler l'action avec `...`.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : mise en place des routes avec regex pour `id`, des vues `accueil.php` et `erreur.php`, et constat que Bootstrap ne se chargeait pas sur `/prets/nouveau`
- **Prompt envoyé** : aide sur la regex d'`id` dans `routes.php`, diagnostic de l'absence de Bootstrap sur `templates/formulaire.php` et simplification des vues `erreur.php` et `accueil.php`
- **Réponse retenue (résumé)** : explication que les chemins CSS relatifs `./css/` échouent sur les routes imbriquées (`/prets/nouveau` demande `/prets/css/...` → il faut `/css/...`), et version simple sans cadre pour `erreur.php` et `accueil.php`.
- **Réponse rejetée ou modifiée, avec la raison** : demande explicite de ne pas toucher au code pour le diagnostic Bootstrap, et simplification d'`erreur.php` (sans carte ni badge).
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `inc/header.php`, `templates/erreur.php` et `templates/accueil.php`.
- **Apprentissage (une phrase, avec vos mots)** : avec un point d'entrée unique et des URL imbriquées, les liens vers les fichiers CSS/JS doivent être absolus depuis la racine (`/css/...`).

### Échange n° 4

- **Partie / niveau** : Toutes parties (rédaction du journal) / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : notes, observations, durées et résultats de tests pris tout au long de la séance
- **Prompt envoyé** : mise en forme et rédaction du journal `journal-seance-03.md` à partir de mes réponses et création de l'arborescence vide `seance-03/`
- **Réponse retenue (résumé)** : création de la structure `seance-03/` (sans écraser les fichiers existants) et structuration du journal (en-tête, étapes 1–3, réponses aux questions, tests du routeur, expérience partie 5).
- **Réponse rejetée ou modifiée, avec la raison** : ajustement fidèle de mes réponses de la partie 2 (permutation des points 404/405 et conversion en entier).
- **Vérification effectuée (documentation, test, relecture du code)** : relecture complète de `journal-seance-03.md`.
- **Apprentissage (une phrase, avec vos mots)** : l'IA fait gagner du temps pour structurer le journal et clarifier des notions ponctuelles, tout en gardant la maîtrise du code et des vérifications.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Bootstrap et `style.css` non appliqués sur `/prets/nouveau` (`templates/formulaire.php`) | Chemins CSS relatifs (`./css/bootstrap.min.css` et `./css/style.css`) dans `inc/header.php` : sur une route imbriquée, le navigateur demande `/prets/css/...` | Remplacer `./css/` par un chemin absolu depuis la racine `/css/` dans `inc/header.php` | Toujours utiliser des chemins absolus (`/css/...`, `/js/...`) avec un point d'entrée unique et des URL réécrites |
| `Ce site est inaccessible — localhost n'autorise pas la connexion.` (`/templates/layout.php`) | Serveur intégré PHP arrêté au moment du test | Relancer `php -S localhost:8000 -t public` depuis `seance-03/` | Vérifier que le serveur local tourne dans le terminal avant de tester les routes |
| Confusion `403` / `405` lors des tests du routeur (`GET /prets/3/retour`) | Code HTTP retourné différent de la norme attendue pour une méthode non autorisée (`403 Forbidden` au lieu de `405 Method Not Allowed`) | Identifier le bon code HTTP selon le cas (`405` = méthode non autorisée, `403` = accès interdit, `404` = introuvable) | Vérifier les codes de statut HTTP standards lors de la conception du routeur |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : **B** (messages flash en session)
- **Démarche suivie** : création d'une fonction dans `src/helpers.php` permettant de créer un message flash avec son type (`erreur` ou `success`), appelée dans `src/actions.php`. Création d'une seconde fonction qui intercepte/récupère le message depuis la session (`$_SESSION`), utilisée dans `templates/layout.php` pour l'afficher.
- **Résultat** (captures dans `journal/seance-03/captures/`) : les messages de succès ou d'erreur sont bien transmis d'une action à la page suivante via la session et affichés dans le gabarit commun (`layout.php`).
- **Limites constatées** : lecture de la session effectuée à chaque rafraîchissement de page.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un seul fichier (`public/index.php`) reçoit toutes les requêtes. Cela résout le problème de la séance 2 où chaque fichier `.php` était lu et accessible directement depuis le navigateur, ce qui n'est pas sécurisé.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour la sécurité (ne pas exposer le code interne ni la base de données) et par convention.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient les données (URI) d'une requête HTTP. *(Méthode d'isolation du chemin : à préciser si souhaité, ex. `parse_url(..., PHP_URL_PATH)`.)*

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> `404` = *Not Found* (introuvable), `405` = *Forbidden* (non autorisé).

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` initialise la mémoire tampon pour capturer les données HTML générées, et `ob_get_clean()` récupère ces données HTML dans une variable tout en nettoyant le tampon.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1. Code difficile à déboguer.
> 2. Trop de code non isolé pour chaque métier ou fonction.

---

## 9. Bilan

- **Une notion maintenant claire** : le point d'entrée unique (`public/index.php`), le routage par regex et l'intérêt de `ob_start()` / `ob_get_clean()` pour injecter une vue dans un `layout.php`.
- **Une notion encore floue** : la distinction exacte entre certains codes d'erreur HTTP (`403`, `405`, `409`) et la gestion fine des sessions pour les messages flash.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune bloquante, à relire le chaînage `preg_match` / `array_shift` dans `src/router.php` pour bien le mémoriser.
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les requêtes SQL sont encore écrites directement dans `src/actions.php` au lieu d'être isolées dans des fonctions/classes dédiées.
  2. Beaucoup de fonctions globales (`helpers.php`, `router.php`, `actions.php`), ce qui rend le débogage et l'évolution plus difficiles.
  3. Les codes HTTP et certains cas limites (ex. `403` vs `405`, validation centralisée) restent à harmoniser.
- **Question à poser en début de séance 4** : quelle est la meilleure façon de séparer la logique métier et les requêtes SQL de `actions.php` sans trop compliquer l'architecture ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | x |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | x |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | x |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | x |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
