# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU002605 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 |
| **Méthode d'installation** | Extraction PHP, ajout dans PATH|
| **Durée de l'installation** | 10 min|


## Résultats des tests


**Test 1, `php -v` :**


php -v
PHP 8.6.1 (cli) (built: Dec 15 2026 21:34:17) (NTS Visual C++ 2026 x64)
Copyright © The PHP Group and Contributors
Built by The PHP Group
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce


**Test 2, extensions :**


php -m | findstr /i "pdo_sqlite sqlite3 mbstring"
mbstring
pdo_sqlite
sqlite3


**Test 3, `php test.php` :**


hp test.php
PHP 8.6.1 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) : oui


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :
