# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003232 |
| **Nom et prénom** | TSIALONINA Herin'Iavo Fitahiana |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Tsialone/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Linux (WSL2 — Ubuntu 26.04.1 LTS) / PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | x |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | x |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0h10 | 1 | Initialisation et établissement de la base de données avec PDO | Syntaxe PDO oubliée | Documentation via un prompt IA |
| 0h05 | 2 | Dynamisation de la page `liste.php` | Sans | Sans |
| 0h15 | 3 | Mise en place du traitement de `formulaire.php` (GET/POST, validation serveur, transaction SQL) | Comprendre comment éviter qu'une actualisation (F5) ne recrée une action après le POST | Redirection HTTP avec `header('Location: liste.php')` et `exit;` (modèle Post/Redirect/Get) |
| 0h10 | 4 | Création de la page détail d'un équipement (`detail.php`) : lecture de l'id en GET, historique des prêts, gestion 404, bouton « Emprunter » conditionnel et redirection depuis `formulaire.php` | Gérer proprement le cas d'un identifiant invalide ou inexistant sans afficher d'erreur PHP | Cast en `(int)`, vérification de l'existence en base avant d'afficher et appel à `http_response_code(404)` |
| 0h15 | 5 | Factorisation prévue de l'en-tête, de la navigation et du pied de page communs (~60 lignes identiques par page) dans `inc/header.php` et `inc/footer.php` | Gérer un titre de page et un lien de navigation actif différents selon chaque page sans dupliquer le HTML | Définir des variables (`$titre`, `$pageActive`) avant d'inclure les fichiers communs avec `require` |
| 0h50 | 6 | Expérience A (30 min) : injection SQL sur `liste.php` via concaténation brute (`WHERE eq.designation = $q`) testée avec `' ' OR 1=1`, puis correction (`prepare`/`execute`). Expérience B (20 min) : faille XSS sur `detail.php` en retirant l'échappement du nom de l'emprunteur (`<script>alert('XSS')</script>`), puis remise de `e()` | Comprendre la différence entre interprétation SQL côté serveur (injection SQL) et interprétation HTML/JS côté navigateur (XSS) | `prepare`/`execute(['q' => $q])` contre l'injection SQL, et fonction `e()` (`htmlspecialchars`) contre le XSS |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
> - **`php init.php`** : au premier lancement, il crée le fichier `.sqlite` et exécute `schema.sql` ; au second lancement, le fichier existe déjà, donc `schema.sql` supprime les tables (`DROP TABLE IF EXISTS`) puis les recrée avec les données initiales.
> - **`PDO::ERRMODE_EXCEPTION`** : permet de remonter et capturer les erreurs SQL (qui resteraient silencieuses sinon) sous forme d'exceptions dans l'application.
> - **Fichier `.sqlite` non versionné** : un fichier correspond à une base de données locale (données binaires générées par `init.php` et évolutives), ce qui n'a pas vocation à être suivi dans Git et poserait des problèmes de conflits ou de verrouillage.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
> - **`<?= ... ?>` vs `<?php echo ... ?>`** : c'est un raccourci équivalent pour afficher une valeur, plus rapide à écrire et plus facile à lire dans du HTML.
> - **`(int)` devant `$eq['id']`** : la valeur récupérée peut être sous forme de chaîne (`string`), donc le cast `(int)` la convertit explicitement en entier (garantissant un identifiant numérique sûr dans l'URL).

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection (`header('Location: liste.php')`), F5 recharge simplement `liste.php` en **GET** : rien n'est ré-envoyé. Sans redirection, le navigateur resterait sur la réponse du **POST** et F5 renverrait les données du formulaire (risque de double enregistrement ou d'erreur car l'équipement est déjà passé à « Prêté »). C'est le principe **Post/Redirect/Get (PRG)**.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :
> - **`include` vs `require`** : les deux insèrent le contenu d'un autre fichier PHP. Si le fichier est introuvable, `include` affiche seulement un avertissement (`Warning`) et le script continue, alors que `require` provoque une erreur fatale (`Fatal error`) et arrête immédiatement l'exécution.
> - **Fragilité du partage de variables entre fichiers** : le fichier inclus dépend de variables globales définies avant le `include` (comme `$titre` ou `$pageActive`). Si on oublie d'initialiser une variable dans une page, si on la nomme mal ou si un autre bout de code l'écrase, on obtient un `Undefined variable` ou un affichage incorrect sans erreur claire au moment de l'appel.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : **Non**, une requête préparée seule ne suffit pas et les deux protections ne sont **pas interchangeables** :
> - La **requête préparée** (`prepare`/`execute`) protège la **base de données** contre l'injection SQL, mais elle stocke le texte tel quel (ex. `<script>alert('XSS')</script>`).
> - L'**échappement HTML** (`e()` / `htmlspecialchars`) protège le **navigateur** contre les failles XSS au moment d'afficher des données dans une page HTML.
> Il faut donc utiliser les deux : requêtes préparées pour parler à SQLite, échappement HTML pour afficher dans le navigateur.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Bloqué par l'attribut HTML `required` côté navigateur (et géré côté serveur si contourné) | Oui |
| E-mail invalide | Bloqué par `type="email"` côté navigateur (et validé par `filter_var` côté serveur si contourné) | Oui |
| Retour antérieur à la sortie | Alerte d'erreur affichée côté serveur et saisies conservées dans le formulaire | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt enregistré en base et état passé à « Prêté » dans `liste.php` | Oui |
| Actualisation (F5) après enregistrement | Simple rechargement de `liste.php` en GET, aucun doublon créé | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Refusé côté serveur (« Cet équipement n'est pas disponible. »), impossible d'emprunter | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
  ```php
  $stringQuery = "SELECT * FROM equipements as eq WHERE eq.designation = $q OR eq.reference = $q ORDER BY eq.reference";
  ```
  *(Façon fréquente chez un débutant : concaténer `$q` brut sans guillemets au lieu de `WHERE eq.designation = '$q' OR '$q' = ''`.)*
- **Recherche normale** (valeur saisie et résultat) : avec la valeur `'Vidéoprojecteur'` (guillemets saisis manuellement dans le champ), la requête est exécutée sans erreur SQL et retourne la ligne correspondante (`VP-001`).
- **Recherche `' OR '1'='1`** : testé avec la saisie `' ' OR 1=1`, la requête obtenue devient :
  ```sql
  SELECT * FROM equipements as eq WHERE eq.designation = ' ' OR 1=1 OR eq.reference = ' ' OR 1=1 ORDER BY eq.reference
  ```
  Résultat affiché : **tous** les équipements de la table sont retournés. Explication : comme `1=1` est toujours vrai, la clause `WHERE` est contournée — la valeur saisie n'est plus traitée comme une donnée, mais exécutée comme du code SQL.
- **Correction appliquée** (copiez la ligne de code) :
  ```php
  $stringQuery = "SELECT * FROM equipements as eq WHERE eq.designation = :q OR eq.reference = :q OR :q = '' ORDER BY eq.reference";
  $stmt = $pdo->prepare($stringQuery);
  $stmt->execute(['q' => $q]);
  ```
- **Résultat après correction** : la même saisie `' ' OR 1=1` est passée en paramètre dans `execute` ; elle est traitée littéralement comme une chaîne de texte et ne renvoie plus aucun équipement (`Aucun équipement`).

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
  ```php
  <b><?= $pret['emprunteur'] ?></b>
  ```
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : à l'ouverture de `detail.php`, une fenêtre d'alerte JavaScript affichant `XSS` s'exécute automatiquement et le nom n'apparaît pas comme du texte dans l'historique.
- **Explication** : sans échappement, PHP injecte la chaîne brute dans le HTML. Le navigateur ne peut pas distinguer une balise écrite par le développeur d'une balise saisie par un utilisateur : il interprète donc `<script>...</script>` comme du code JavaScript et l'exécute.
- **Correction appliquée et résultat** : remise de la fonction `e()` :
  ```php
  <b><?= e($pret['emprunteur']) ?></b>
  ```
  Après rechargement de la page, plus aucune alerte ne s'affiche : les chevrons `<` et `>` sont convertis en entités HTML (`&lt;` et `&gt;`) et `<script>alert('XSS')</script>` est affiché littéralement comme du texte.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 6 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : ~10 min d'essai sur la recherche dans `liste.php` ; confusion entre la valeur de retour de `prepare()` (`PDOStatement`) et celle de `execute()` (`bool`)
- **Prompt envoyé** : « Quelles sont les fonctions PDO utiles pour une requête préparée et quels sont les types de retour de `prepare()` et `execute()` ? »
- **Réponse retenue** (résumé) : `prepare()` retourne un objet `PDOStatement` (ou `false` en cas d'échec) ; `execute()` retourne un booléen (`true`/`false`), et c'est sur le `PDOStatement` qu'on appelle ensuite `fetch()` ou `fetchAll()` pour récupérer les lignes.
- **Réponse rejetée ou modifiée**, avec la raison : aucun code complet généré/copié ; j'ai uniquement adapté ma requête préparée dans `liste.php` avec le paramètre nommé `:q`.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture de `liste.php` et test dans le navigateur avec une recherche normale et `' ' OR 1=1`.
- **Apprentissage** (une phrase, avec vos mots) : on ne récupère pas les résultats depuis le retour de `execute()` (qui est un booléen), mais en appelant `fetch()` / `fetchAll()` sur l'objet `PDOStatement` retourné par `prepare()`.

### Échange n° 2

- **Partie / niveau** : Toutes les parties (mise en forme du journal) / niveau 3 (défi)
- **Essai seul avant le prompt** : rédaction de mes propres notes, durées, observations et tests tout au long de la séance
- **Prompt envoyé** : demande de structuration et de rédaction des sections du journal de séance (parties 4, 5, 6 et expériences A/B) à partir de mes réponses et du code existant
- **Réponse retenue** : reformulation claire et structurée des étapes, des expériences de sécurité (avec extraits de code exacts issus de `liste.php` et `detail.php`) et des réponses aux questions
- **Réponse rejetée ou modifiée** : vérification et ajustement de l'expérience A pour bien faire apparaître le test exact avec `WHERE eq.designation = $q` et `' ' OR 1=1`
- **Vérification effectuée** : relecture complète de `journal-seance-02.md` et comparaison avec le code source de `seance-02/`
- **Apprentissage** : l'IA est utile pour structurer et clarifier un compte rendu technique, à condition de toujours vérifier que chaque détail correspond exactement au code et aux tests réellement effectués.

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

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
