# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003232 |
| **Nom et prénom** | TSIALONINA Herin'Iavo Fitahiana |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2h30 |
| **Dépôt public** | https://github.com/Tsialone/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | modif journal |
| **Système et version de Composer et PHP** | Ubuntu 26 / PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | x | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | x | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | x |
| Lire le code source d'une bibliothèque | ☐ | ☐ | x | ☐ |
| Comparer code maison et framework | ☐ | x | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Requêtes préparées PDO (abstraction de connexion et exécution SQL)
2. Méthodes CRUD génériques (`tous`, `trouver` par `id`, etc.)
3. Routeur HTTP et chargement automatique (`autoload.php` / `Router.php`)

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0h05 | 1 | Remplacement de l'autoloader maison par celui de Composer | Sans | Sans |
| 0h15 | 2 | Création des routes adaptées à Flight et réutilisation des helpers | Sans | Sans |
| 0h50 | 3 | Implémentation de `render()` et `redirect()` de Flight | Sans | Sans |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :
> - **`composer.lock`** : c'est un fichier « contrat » qui fige les versions exactes du framework et de toutes les dépendances (et sous-dépendances) installées. On le versionne pour garantir que n'importe quelle machine (collègue, serveur, CI) installe exactement les mêmes versions.
> - **`composer install` vs `composer update`** :
>   - `composer install` lit `composer.lock` (s'il existe) et installe les versions exactes qui y sont figées.
>   - `composer update` lit `composer.json`, résout les nouvelles versions compatibles, les installe et réécrit `composer.lock`.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
> - **Création du contrôleur** : j'écris la classe du contrôleur dans mon code, mais c'est **Flight** qui instancie automatiquement l'objet contrôleur et appelle sa méthode lors du routage (avec `[Classe::class, 'methode']`).
> - **Paramètre `int $id`** : si la route ne capture pas/ne passe pas le paramètre correctement (ou avec typage strict alors que l'URL fournit une chaîne `string`), cela provoque une erreur serveur **500 Internal Server Error** (crash / `TypeError` ou `ArgumentCountError`). Il faut déclarer la route avec le paramètre nommé et sa contrainte (ex. `@id:[0-9]+`).

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil (`200`) | Oui |
| `GET /equipements/2` | Page détail (`200`) | Oui |
| `GET /equipements/abc` | `404` | Oui |
| `GET /equipements/999` | `404` | Oui |
| `POST /prets/nouveau` avec des données invalides | `200` (formulaire réaffiché avec erreurs) | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | À vérifier (`302` / `303`) | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | `405` | Oui |
| `php tests/modeles.php` | À vérifier | |

### Comparaison séance 4 / séance 5 (Partie 4)

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `app/Core/Request.php` (30 lignes) | Géré automatiquement par `Flight::request()` / `Flight::start()` | ~30 lignes (`Request.php` supprimé) |
| Correspondance des routes | `app/Core/Router.php` (57 lignes, `preg_match`) | `Flight::route(...)` dans `config/routes.php` (16 lignes) | ~57 lignes (`Router.php` supprimé) |
| Paramètres d'URL | Captures regex `(\d+)` extraites dans `Router.php` | Paramètres nommés `@id:[0-9]+` injectés par Flight | Inclus dans `Router.php` (~15 lignes) |
| Lecture de GET et POST | `Request.php` + `$_GET` / `$_POST` | `Flight::request()->query` / `data` (ou `$_GET` / `$_POST`) | ~10 lignes |
| Rendu des vues | `Contoller::vue()` (`ob_start`, `extract`, `require`) | `Flight::render()` | ~15–20 lignes |

- **Conclusion** :
  - **Pris en charge par Flight** : chargement automatique (via Composer), routage HTTP et contraintes d'URL (`@id:[0-9]+`), extraction des paramètres, lecture de la requête (`Flight::request()`), rendu des vues (`Flight::render()`), redirections (`303`) et réponses d'erreurs HTTP (`404`, `405`).
  - **Restant à ma charge** : les modèles et requêtes SQL/PDO (`Equipement`, `Pret`), la validation et les règles de gestion (durée max de 14 jours, disponibilité), les contrôleurs métier et les gabarits HTML (`app/Views/`).

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, lignes 151–162 (méthode `matchUrl()`), où `preg_replace_callback` convertit `@id:[0-9]+` en groupe nommé `(?P<id>[0-9]+)`, puis `preg_match` à la ligne 167.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : `405 Method Not Allowed`, décidé dans `vendor/flightphp/core/flight/net/Router.php` (lignes 283–288 : l'URL correspond mais pas la méthode HTTP) puis envoyé dans `vendor/flightphp/core/flight/Engine.php` (lignes 916–920 : `$this->halt(405, ...)`).
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : `303` (*See Other*) dans `vendor/flightphp/core/flight/Engine.php` ligne 928 (`_redirect(string $url, int $code = 303)`), contre `302` (*Found*) par défaut avec `header("Location: ...")` en séance 4.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (Composer et autoloading PSR-4)
- **Essai seul avant le prompt (durée, résultat)** : ~5 min ; remplacement de l'autoloader maison, puis erreur `Class "App\Models\Equipement" not found` et questions sur `composer.lock`.
- **Prompt envoyé** : Questions sur l'installation de Composer sous Linux, le mapping PSR-4 dans `composer.json`, la casse des namespaces et le rôle de `composer.lock` (`install` vs `update`).
- **Réponse retenue (résumé)** : Ajout de `"autoload": { "psr-4": { "App\\": "app/" } }`, exécution de `composer dump-autoload`, vérification de la casse exacte sous Linux (`app/Models/Equipement.php`) et confirmation que `composer.lock` fige les versions exactes pour toutes les machines.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : Exécution de `composer dump-autoload` et vérification que toutes les classes `App\Models\*` et `App\Controllers\*` se chargent via `vendor/autoload.php`.
- **Apprentissage (une phrase, avec vos mots)** : Un seul mapping PSR-4 `"App\\": "app/"` dans `composer.json` suffit pour charger tous les sous-dossiers tant que la casse correspond.

### Échange n° 2

- **Partie / niveau** : Partie 2 (Configuration et routage FlightPHP)
- **Essai seul avant le prompt (durée, résultat)** : ~15 min ; écriture de `public/index.php` et des routes dans `config/routes.php`, puis erreur `500` / `TypeError` avec `int $id`.
- **Prompt envoyé** : Questions sur la structure de `index.php`, la syntaxe `Flight::route('GET /prets/nouveau', ...)`, la regex `[0-9]+` et l'erreur `TypeError` sur `@id:\d+`.
- **Réponse retenue (résumé)** : Flight passe toujours les paramètres d'URL en `string` ; il faut accepter `string $id` (ou sans typage strict) puis caster `(int) $id`, et préférer `@id:[0-9]+` (au moins un chiffre de 0 à 9) avant les routes dynamiques.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : Test des routes `/`, `/equipements/2`, `/equipements/abc`, `/prets/nouveau` dans le navigateur.
- **Apprentissage (une phrase, avec vos mots)** : Les paramètres capturés dans une route Flight arrivent en `string`, il faut donc les convertir en entier côté contrôleur.

### Échange n° 3

- **Partie / niveau** : Partie 3 (Vues, erreurs 500/404 et requêtes HTTP)
- **Essai seul avant le prompt (durée, résultat)** : ~50 min ; erreur `500` dans `vue()` en migrant vers `Flight::render()` / `Flight::redirect()` et erreurs `Undefined array key`.
- **Prompt envoyé** : Questions sur l'erreur `500` dans `vue()`, l'initialisation des données de formulaire, `Flight::map('notFound', ...)` et le remplacement de `$_GET` / `$_POST`.
- **Réponse retenue (résumé)** : Activer `Flight::set('flight.handle_errors', false)` en dev pour voir les vraies erreurs, utiliser `extract($data, EXTR_SKIP)` ou `Flight::render()`, initialiser les clés vides du formulaire, surcharger `notFound` via `Flight::map()`, et utiliser `Flight::request()->data` / `query`.
- **Réponse rejetée ou modifiée, avec la raison** : Conservation de nos helpers simples (`vue()`, `flash_message()`) adaptés à la structure existante.
- **Vérification effectuée (documentation, test, relecture du code)** : Vérification des codes HTTP `200`, `404`, `405` et de l'affichage des formulaires et erreurs.
- **Apprentissage (une phrase, avec vos mots)** : `Flight::set('flight.handle_errors', false)` permet d'afficher les vraies erreurs PHP au lieu d'une page `500` générique pendant le développement.

### Échange n° 4

- **Partie / niveau** : Parties 4 & 5 (Comparaison et lecture du code source de Flight)
- **Essai seul avant le prompt (durée, résultat)** : Vérification des routes et recherche dans `vendor/flightphp/core/`.
- **Prompt envoyé** : Demande d'aide pour dresser le tableau comparatif (lignes supprimées entre `seance-04` et `seance-05`) et repérer les lignes exactes dans le code source de Flight (`@id:[0-9]+`, `405`, redirection).
- **Réponse retenue (résumé)** : Identification des fichiers/lignes exacts : `Route.php:151-162` (`preg_replace_callback`), `Router.php:283-288` + `Engine.php:916-920` (code `405`), et `Engine.php:928` (`_redirect` avec code `303` par défaut au lieu de `302`).
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : Lecture directe des fichiers dans `seance-05/vendor/flightphp/core/` et comptage des lignes de `seance-04/app/Core/`.
- **Apprentissage (une phrase, avec vos mots)** : Lire le code source du framework dans `vendor/` permet de comprendre exactement comment les routes deviennent des regex et pourquoi Flight renvoie `405` ou `303`.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A (routes JSON avec `Flight::json()` : `GET /api/equipements` et `GET /api/equipements/@id:[0-9]+`).
- **Démarche suivie** : Ajout des méthodes `getAll()` et `getById($id)` dans `app/Controllers/EquipementController.php` avec `\Flight::json(['data' => ..., 'message' => ...], $code)` (`200` si trouvé, `404` sinon), et déclaration des deux routes dans `config/routes.php`.
- **Résultat** (captures dans `journal/seance-05/captures/`) : Les endpoints `/api/equipements` et `/api/equipements/{id}` répondent bien en JSON avec les codes `200` / `404`.
- **Limites constatées** : `Equipement::trouver($id)` est appelé deux fois dans `getById()`, `data` vaut `false` au lieu de `null` en `404`, et les erreurs globales du routeur (`404`/`405` hors `/api/...`) restent en HTML.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Installation des dépendances et frameworks avec gestion facile des versions (et chargement automatique des classes).

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Parce que `vendor/` est trop lourd et peut être régénéré à l'identique via `composer install` grâce aux versions figées dans `composer.lock`.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Via la méthode `map` du routeur (`Flight::route(..., [Controleur::class, 'methode'])`) qui associe le motif d'URL au contrôleur et à sa méthode.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Aucun constaté dans mon usage.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 1. Les modèles (accès base de données, validation et règles métier).
> 2. La génération / documentation des routes (et les gabarits HTML).

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> - **Utiliser** : pour un CRUD simple ou une petite API sur un serveur modéré (léger et rapide à déployer).
> - **S'en passer** : pour un très petit script sans routage, ou à l'inverse un gros projet nécessitant un framework complet avec ORM/sécurité intégrés.

---

## 9. Bilan

- **Une notion maintenant claire** : Flight et ses méthodes (`route()`, `render()`, `redirect()`, `json()`, `request()`, `map()`)
- **Une notion encore floue** : Sans
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Sans
- **Part du travail assistée par l'IA** (estimation en %) : 60 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker installé et opérationnel
  2. `Docker version 29.10.1, build c48360f`
  3. Prêt pour la séance 6
- **Question à poser en début de séance 6** : Sans

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | x |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | x |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | x |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | x |
| Comparer code maison et framework | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
