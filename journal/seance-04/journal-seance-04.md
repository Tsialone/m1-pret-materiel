# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003232 |
| **Nom et prénom** | TSIALONINA Herin'Iavo Fitahiana |
| **Date** | 29/12/2026 |
| **Durée réelle** | 5h30 |
| **Dépôt public** | https://github.com/Tsialone/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | patie 5 6 |
| **Système et version de PHP** | Ubuntu 26 / PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | x |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | x |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | x | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0h15 | 1 | Mise en place de l'arborescence MVC et création des méthodes `static` dans `Equipement` | Autocomplétion et navigation (Ctrl + Clic) de PhpStorm ne fonctionnaient pas | Suppression du fichier `.idea/modules.xml` (et `.iml`) puis redémarrage de PhpStorm |
| 0h30 | 2 | Création de `autoload.php` et test avec `essaie.php` | Gestion des `\\` et des délimiteurs dans la regex | Compréhension du rôle des délimiteurs et de l'échappement dans les regex |
| 1h20 | 3 | Création des classes et implémentation du routeur (`Router`) | Codage à la main et erreurs de syntaxe PHP sur l'héritage et la réflexion | Tests et recherche de documentation avec l'IA |
| 0h20 | 4 | Écriture et exécution des tests des modèles dans `tests/modeles.php` (`Equipement` et `Pret`) | Caractère accentué tronqué (`Cam`) avec `substr()` sur `"Caméra"` | Remplacement par `mb_substr(..., 'UTF-8')` pour gérer l'UTF-8 |
| 0h15 | 5 | Implémentation de la fonction de test (`verifier()`) et des scénarios de test | Compréhension des arguments attendus par la fonction de test | Compréhension de la différence entre test unitaire et test d'intégration |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse :
> - **`static` devant une méthode** : la méthode appartient à la classe et peut être appelée directement depuis n'importe où via `Classe::methode()`, sans créer d'instance (`new`).
> - **Connexion dans une propriété statique** : une propriété `static` est unique et partagée au niveau de la classe, ce qui permet de conserver une seule connexion PDO réutilisable partout sans rouvrir la base à chaque requête.
> - **`self::` vs `$this->`** : `self::` permet d'accéder aux membres statiques de la classe, tandis que `$this->` permet d'accéder aux membres d'une instance (un objet créé avec `new`).

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
> - **Quand PHP appelle le chargeur** : une fois `autoload.php` importé, PHP appelle automatiquement la fonction enregistrée (`spl_autoload_register`) dès qu'on utilise une classe qui n'est pas encore chargée en mémoire.
> - **Si le nom du fichier ne correspond pas au nom de la classe** : le fichier ne sera pas trouvé ni importé, ce qui déclenche une erreur fatale (`Class ... not found`).

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :
> - **Visibilité de `erreur()`** : contrairement aux méthodes `protected` réservées aux classes filles (comme `vue()` ou `rediriger()`), `erreur()` est `public` afin de pouvoir être appelée à la fois par les contrôleurs enfants et depuis l'extérieur (notamment par le `Router` pour les erreurs 404/405).
> - **Validation dans le modèle** : on gagne en isolation et en clarté en centralisant les règles métier dans le modèle, ce qui évite de les dupliquer dans les contrôleurs.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les routes, le filtrage HTTP (`Request`, `Router`), les contrôleurs et les vues restent impossibles à tester ainsi, car `tests/modeles.php` s'exécute en ligne de commande (CLI) sans requête HTTP ni serveur web (`$_SERVER`, `$_GET`, `$_POST`, en-têtes/redirections HTTP et rendu HTML ne sont pas simulés).

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Seulement **2 fichiers** ont été modifiés (`app/Models/Pret.php` pour la règle de validation et `tests/modeles.php` pour le test). En séance 2, il aurait fallu ajouter du code brut directement dans la page PHP du formulaire/traitement, qui n'était ni réutilisable (non transportable) ni testable isolément.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 vérifications écrites / 10 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | 0 occurrence | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | 0 occurrence | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | 1 occurrence dans `app/Models/Pret.php:58` (`$_POST['remarques']`) | Non (à remplacer par `$valeurs['remarques']`) |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | À vérifier dans le navigateur / avec `curl` | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 2 fichiers seulement (`app/Models/Pret.php` et `tests/modeles.php`).
- **Même modification dans la séance 2 : fichiers concernés** : ajout de code brut directement dans la page PHP du formulaire (`nouveau_pret.php`), couplé au HTML et non transportable ailleurs.
- **Conclusion sur la séparation des responsabilités** : la logique métier est isolée dans le modèle, donc la modification est localisée, réutilisable et directement testable sans toucher aux contrôleurs ni aux vues.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (Mise en place et IDE)
- **Essai seul avant le prompt (durée, résultat)** : ~15 min ; arborescence comprise, mais PhpStorm ne proposait que `::class` et Ctrl+Clic ne fonctionnait pas malgré le redémarrage et l'invalidation du cache.
- **Prompt envoyé** : Demande de création de l'arborescence MVC dans `seance-04/` sans toucher au code, puis diagnostic du blocage de PhpStorm.
- **Réponse retenue (résumé)** : Création de l'arborescence et identification du fichier `.idea/modules.xml` qui référençait un `.iml` inexistant (`harmonisation_competences_m1_tsial.iml` au lieu de `m1-pret-materiel.iml`), empêchant l'indexation des classes.
- **Réponse rejetée ou modifiée, avec la raison** : Piste initiale sur le *Power Save Mode* / cache WSL écartée car déjà testée sans succès.
- **Vérification effectuée (documentation, test, relecture du code)** : Suppression de `.idea/modules.xml` et `.iml`, redémarrage de PhpStorm et vérification que Ctrl+Clic fonctionne.
- **Apprentissage (une phrase, avec vos mots)** : Si PhpStorm n'indexe aucune classe du projet malgré un *Invalidate Caches*, il faut vérifier `.idea/modules.xml`.

### Échange n° 2

- **Partie / niveau** : Partie 1 (Modèles, PDO et SQLite)
- **Essai seul avant le prompt (durée, résultat)** : Implémentation de `Equipement::tous()`, `trouver()` et `decompte()` avec des doutes sur la casse, le nettoyage de requête et les paramètres `NULL`.
- **Prompt envoyé** : Questions sur le nettoyage des requêtes multi-lignes, la comparaison insensible à la casse en SQLite, `fetch()` vs `fetchAll()`, l'affichage de la requête avec paramètres, et la gestion de `IS NULL` dans `Equipement::tous()`.
- **Réponse retenue (résumé)** : Pas besoin de nettoyer la chaîne SQL (utiliser `trim()` sur les entrées PHP), `COLLATE NOCASE` / `LOWER()`, `fetch()` retourne une ligne ou `false`, `debugDumpParams()` pour inspecter, et `(:recherche IS NULL OR eq.designation LIKE :recherche)` en passant `null` si vide.
- **Réponse rejetée ou modifiée, avec la raison** : Conservation d'un helper `Database::cleanQuery()` dans mes modèles par choix personnel.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture et exécution des requêtes dans `Equipement.php` via `tests/modeles.php`.
- **Apprentissage (une phrase, avec vos mots)** : En SQL avec PDO, pour un filtre optionnel, on teste `(:param IS NULL OR colonne LIKE :param)` en passant `null` depuis PHP.

### Échange n° 3

- **Partie / niveau** : Partie 2 (Autoloader, Namespaces et Chemins)
- **Essai seul avant le prompt (durée, résultat)** : ~30 min ; écriture de `app/autoload.php` et tests dans `essaie.php` avec des erreurs `not found` et des problèmes d'échappement `\\`.
- **Prompt envoyé** : Questions sur `spl_autoload_register`, `require_once` vs `use`, l'écriture des `/` et `\\` en PHP et regex `#`, `const RACINE = realpath(...)`, et pourquoi `App\Models\Equipement` / `app\Controllers\AccueilController` échouaient.
- **Réponse retenue (résumé)** : `spl_autoload_register` charge les classes à la demande ; `use` ne crée qu'un alias ; l'antislash se double en PHP (`\\`) et `str_starts_with` / `str_replace` évitent la regex ; le préfixe dans `autoload.php` devait être `'App\\'` (et non `'App\\Models\\'`) avec la bonne casse (`AccueilController::class`).
- **Réponse rejetée ou modifiée, avec la raison** : Remplacement des regex complexes par `str_starts_with()` et `str_replace()` plus simples.
- **Vérification effectuée (documentation, test, relecture du code)** : Test réussi avec `app/autoload.php` et chargement des modèles/contrôleurs.
- **Apprentissage (une phrase, avec vos mots)** : Le chargeur PSR-4 associe le préfixe `App\` au dossier `app/` et le namespace doit respecter exactement la casse des dossiers et fichiers.

### Échange n° 4

- **Partie / niveau** : Partie 3 (POO, Contrôleurs, Héritage et Helpers)
- **Essai seul avant le prompt (durée, résultat)** : ~1h20 ; écriture à la main de `Controller`, `Router` et contrôleurs enfants, puis blocage sur `flash_message()` undefined malgré le `require` dans `index.php`.
- **Prompt envoyé** : Questions sur les Property Hooks, `stdClass`, `is_object` / `instanceof` / `class_exists`, `private` vs `protected` (comparé à Java), puis diagnostic de la fonction helper `undefined`.
- **Réponse retenue (résumé)** : `protected` en PHP autorise l'accès aux classes filles (pas au package comme en Java) ; `is_class()` n'existe pas (`class_exists()` / `instanceof`) ; l'erreur *undefined function* venait du fait que `flash_message()` (dans l'ancien `src/helpers.php`) n'avait pas été recopiée dans `app/helpers.php`, et d'une faute de frappe `Contoller` au lieu de `App\Core\Controller`.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune ; les Property Hooks PHP 8.4+ ont été notés pour culture générale sans être utilisés ici.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de `app/helpers.php`, `src/helpers.php` et `app/Controllers/PretController.php`.
- **Apprentissage (une phrase, avec vos mots)** : En PHP, `protected` s'applique uniquement à l'héritage (contrairement au package Java) et un `require` dans `index.php` ne suffit pas si la fonction manque dans le fichier inclus.

### Échange n° 5

- **Partie / niveau** : Partie 4 (Tests des modèles en CLI)
- **Essai seul avant le prompt (durée, résultat)** : ~20 min ; incompréhension initiale des arguments de `verifier(bool $condition, string $message)` et affichage d'un caractère cassé `('Cam')` dans la sortie.
- **Prompt envoyé** : Demande d'explication des consignes de `tests/modeles.php`, aide à la structuration des tests, puis question sur l'affichage `('Cam')`.
- **Réponse retenue (résumé)** : Structure complète de `tests/modeles.php` (10 vérifications sur `Equipement` et `Pret`) et explication que `substr()` coupe par octets et coupe le `é` UTF-8 en deux : remplacement par `mb_substr(..., 0, 4, 'UTF-8')`.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : Exécution de `php tests/modeles.php` -> 10/10 vérifications réussies avec affichage propre `'Camé'`.
- **Apprentissage (une phrase, avec vos mots)** : En PHP, pour découper une chaîne avec accents (UTF-8), il faut utiliser `mb_substr()` plutôt que `substr()`.

### Échange n° 6

- **Partie / niveau** : Partie 5 (Validation, Exceptions et Règle des 14 jours)
- **Essai seul avant le prompt (durée, résultat)** : Implémentation de la règle des 14 jours dans `Pret.php` et gestion des erreurs/exceptions.
- **Prompt envoyé** : Questions sur `$erreurs['champ']`, l'alignement de `$data` avec `$_POST`, la création d'une exception 404 (`NotFoundException`), et le calcul de différence entre deux dates SQLite en PHP.
- **Réponse retenue (résumé)** : Utiliser `reset($erreurs)` pour lever `\InvalidArgumentException` si le tableau d'erreurs n'est pas vide, créer une exception héritant de `\RuntimeException`, et utiliser `new DateTimeImmutable($dateSql)` avec `$date1->diff($date2)->days` pour calculer l'écart en jours.
- **Réponse rejetée ou modifiée, avec la raison** : Utilisation de `parseDate()` dans `app/helpers.php` pour factoriser la création de `DateTimeImmutable`.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de `Pret::valider()` et test de la règle des 14 jours.
- **Apprentissage (une phrase, avec vos mots)** : `DateTimeImmutable` et `diff()->days` permettent de comparer et calculer facilement des durées entre dates SQLite.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Autocomplétion `Database::` limitée à `class` et `Ctrl+Clic` inactif (`.idea/modules.xml:5`, `app/Models/Equipement.php:11`) | `.idea/modules.xml` pointait vers un fichier `.iml` inexistant (`harmonisation_competences_m1_tsial.iml`) | Suppression de `.idea/modules.xml` et `.iml`, puis redémarrage de PhpStorm | Vérifier la config `.idea/` après un renommage de projet |
| `return self::$$pdo;` (`app/Core/Database.php:19`) | Faute de frappe avec double `$` (`$$pdo` au lieu de `$pdo`) | Remplacement par `return self::$pdo;` | Activer les inspections PhpStorm et tester la connexion dès la Partie 1 |
| `Class "App\Models\Equipement" not found` / `app\Controllers\AccueilController` (`app/autoload.php:3`) | Préfixe `'App\\Models\\'` trop restrictif dans `autoload.php` et minuscule dans `app\Controllers\...` | Utilisation du préfixe `'App\\'` dans `autoload.php` et de `AccueilController::class` | Respecter la convention PSR-4 (`App\` → `app/`) et la casse exacte |
| `Call to undefined function flash_message()` / `\App\Controllers\Contoller` (`app/Controllers/PretController.php:9,23`) | `flash_message()` restée dans `src/helpers.php` (absente de `app/helpers.php`) et faute de frappe `Contoller` | Ajouter `flash_message()` dans `app/helpers.php` et corriger l'héritage vers `App\Core\Controller` | Lister les helpers à migrer de `src/` vers `app/` et utiliser `use App\Core\Controller;` |
| Affichage `('Cam')` dans `tests/modeles.php:30` | `substr()` coupe par octets et coupe le `é` UTF-8 (2 octets) en deux | Remplacement par `mb_substr($tous[0]['designation'], 0, 4, 'UTF-8')` | Toujours utiliser `mb_substr()` pour découper des chaînes UTF-8 |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : Méthode `json()` dans le contrôleur de base et route `GET /api/equipements` renvoyant la liste en JSON avec l'en-tête `Content-Type: application/json`.
- **Démarche suivie** : Ajout d'une méthode `json()` dans le contrôleur de base (`header('Content-Type: application/json; charset=utf-8')`, `http_response_code()` et `json_encode()`), création de l'action `getAll()` dans `app/Controllers/EquipementController.php` appelant `Equipement::tous()`, et ajout de la route `['GET', '#^/api/equipements$#', [EquipementController::class, 'getAll']]` dans `config/routes.php`.
- **Résultat** (captures dans `journal/seance-04/captures/`) : L'appel à `/api/equipements` retourne bien la liste des équipements au format JSON avec le bon en-tête HTTP.
- **Limites constatées** : Pas de pagination ni de format d'erreur JSON dédié (les erreurs 404/405 du routeur renvoient encore du HTML).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> - **Modèle** : accès direct qui communique avec la base de données.
> - **Vue** : affiche la page avec les données reçues.
> - **Contrôleur** : fait le lien entre le modèle et la vue.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 1. Le contrôleur dépend du modèle et de la vue.
> 2. La vue et le modèle sont indépendants l'un de l'autre (pas de SQL dans les vues/contrôleurs, pas de HTML dans les modèles).

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Évite d'écrire `require` à chaque utilisation d'une classe en chargeant automatiquement le fichier correspondant à son namespace (ex. `App\...` → `app/...`).

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Pour que le code reste fiable et éviter d'introduire une régression (brèche) à chaque nouvelle fonctionnalité implémentée.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> - **`static`** : méthode accessible directement depuis la classe sans instance (ex. `Equipement::tous()` ou `Pret::valider()`).
> - **Méthode d'instance** : accessible uniquement depuis une instance créée avec `new` (ex. `json()` dans `Controller.php`, appelée via `$this->json()`).

**6. Deux limites de ce MVC fait maison**

> 1. Les routes, contrôleurs et vues restent difficiles à tester automatiquement (dépendance directe à `$_GET`, `$_POST`, `header()`, etc.).
> 2. Pas d'injection de dépendances ni de conteneur de services (couplage direct aux méthodes `static` comme `Database::connexion()`).

---

## 9. Bilan

- **Une notion maintenant claire** : `protected`, `private`, `public`
- **Une notion encore floue** : Sans
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Sans
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Requêtes préparées PDO (abstraction de connexion et exécution SQL)
  2. Méthodes CRUD génériques (`tous`, `trouver` par `id`, etc.)
  3. Routeur HTTP et chargement automatique (`autoload.php` / `Router.php`)
- **Question à poser en début de séance 5** : Sans

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | x |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | x |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | x |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
