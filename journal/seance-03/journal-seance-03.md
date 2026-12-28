# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003232 |
| **Nom et prénom** | TSIALONINA Herin'Iavo Fitahiana |
| **Date** |  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Tsialone/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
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

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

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
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
