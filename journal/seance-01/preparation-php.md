# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003232 |
| **Système** (Windows, macOS, Linux et version) | Linux (WSL2 — Ubuntu 26.04.1 LTS) |
| **Méthode d'installation** | Gestionnaire de paquets `apt` (`sudo apt install php-cli php-sqlite3 php-mbstring php-xml php-curl unzip`) |
| **Durée de l'installation** | ~3 minutes (installation et vérifications) |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.5.4 (cli) (built: Dec 17 2026 12:10:49) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.5.4, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.4, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.5.4 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui (`http://localhost:8000` renvoie `<h1>Bonjour depuis PHP 8.5.4</h1>`)

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune erreur rencontrée | — | — |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :

- **Prompt envoyé** : Demande de compléter le compte rendu `journal/seance-01/preparation-php.md` à partir de l'environnement WSL déjà testé manuellement et de faire un commit (avec le numéro ETU003232).
- **Réponse retenue** : Exécution des commandes de vérification dans WSL, rédaction du compte rendu avec les sorties exactes et création du commit Git pour `journal/seance-01/preparation-php.md`.
- **Vérification effectuée** : Exécution directe dans WSL de `php -v`, `php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"`, `php test.php` et requête sur `http://localhost:8000`, puis vérification du fichier généré et de `git status` / `git log`.
