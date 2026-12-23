# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005832 |
| **Nom et prénom** | RAKOTOMALALA Niriantsoa Serge Antonio |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | https://github.com/AntonioRak54/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Ajout du Dernier commit |
| **Système et version de PHP** | Manjaro Linux — PHP 8.5.12 (extension `pdo_sqlite` activée via `/etc/php/conf.d/20-sqlite.ini`)  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le SQL, la logique PHP et le HTML sont mélangés dans chaque page (une page = un fichier).
2. Les variables partagées entre les includes sont globales et implicites (risque d'écrasement ou d'oubli).
3. La même structure de validation et de requêtes est répétée dans plusieurs pages.

**Comparaison avec l'état actuel du code** : ces trois défauts sont toujours présents dans `seance-02/` (et dans la copie initiale de `seance-03/`) : chaque page (`index.php`, `liste.php`, `detail.php`, `formulaire.php`) mélange SQL, logique et HTML, transmet `$titrePage` et `$pageActive` par portée globale aux includes, et répète la connexion, la validation et les requêtes. La réorganisation de la séance 3 vise précisément à les corriger (point d'entrée unique, actions, gabarits et helpers séparés).

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21:52 | Mise en place | `seance-02/` copié en `seance-03/` sans modifier la séance 2 ; arborescence créée (`public/index.php`, `src/`, `templates/`, `data/`, `.gitignore`, `schema.sql`, `init.php`) | `seance-03/` existait déjà vide, la copie a d'abord créé `seance-03/seance-02/` | Contenu remonté à la racine de `seance-03/` puis dossier imbriqué supprimé |
| 21:55 | 1 | `public/index.php` créé avec le script d'observation ; serveur lancé avec `php -S 127.0.0.1:8000 -t seance-03/public` ; testé `/`, `/equipements`, `/equipements/3?q=cam`, `/n-importe-quoi` ; `chemin_courant()` complété dans `src/helpers.php` (`parse_url` + `rtrim`) ; `src/config.php` (`RACINE`, `DB_FILE`, `NOM_APPLICATION`) et `src/db.php` (connexion PDO unique via variable `static`) | Aucune | `parse_url` isole le chemin, `rtrim($chemin, '/')` retire la barre finale sauf pour `/` ; `static $pdo` garde une seule connexion par requête (vérifié : deux appels à `connecter()` renvoient la même instance) |
| 22:15 | 2.1 | `src/routes.php` complété : motifs `#^/equipements/(\d+)$#` et `#^/prets/(\d+)/retour$#` ; testé `/equipements/3` (capture `3`), `/equipements/abc` (aucune route), `/prets/12/retour` (capture `12`) | Comprendre le rôle du `+` dans `(\d+)` | `\d` capture un chiffre, `\d+` en capture un ou plusieurs |
| 22:20 | 2.2 | `src/router.php` complété : `preg_match` pour parcourir les routes, `intval` sur les paramètres capturés, `erreur(405, ...)` si le chemin existe pour une autre méthode, `erreur(404, ...)` sinon | `POST /equipements` affichait à la fois 405 et 404 car `erreur()` ne stoppait pas le script | Ajout de `exit;` dans `erreur()` après l'affichage ; `php -l` OK |
| 22:34 | 2.3 | `src/actions.php` créé avec les actions provisoires ; `public/index.php` inclut `config.php`, `db.php`, `helpers.php`, `actions.php`, `router.php`, charge `routes.php` et appelle `repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes)` | Aucune | Tests `curl` : `/` → `action_accueil`, `/equipements` → `action_liste`, `/equipements/3` → `action_detail : 3`, `/equipements/abc` → 404, `/prets/nouveau` → `action_formulaire`, `POST /equipements` → 405 seul, `POST /prets/12/retour` → `action_retour : 12` |
| 23:02 | 3 | Migration complète vers l'architecture : `src/helpers.php` (`e`, `classe_etat`, `url`, `vue` avec `extract`/`ob_start`/`ob_get_clean`, `rediriger` 303, `erreur`, `chemin_courant`) ; `src/actions.php` avec les 6 actions (liste filtrée préparée, détail + historique, formulaire GET/POST validé, transaction prêt, retour par transaction) ; `templates/layout.php`, `accueil.php`, `liste.php`, `detail.php`, `formulaire.php`, `erreur.php` ; `init.php` branché sur `src/config.php` et `src/db.php` ; CSS déplacé dans `public/css/style.css` ; anciens fichiers (`index.php`, `liste.php`, `detail.php`, `formulaire.php`, `inc/`) supprimés de `seance-03/` | Aucun gabarit ne doit accéder à la base ni à `$_GET`/`$_POST`, et les liens doivent éviter `.php` | Toute la logique et les lectures de superglobales restent dans `src/actions.php` ; les gabarits ne reçoivent que des variables préparées et tous les liens passent par `url()` ; bouton « Enregistrer le retour » en POST vers `/prets/{id}/retour` |
| 23:11 | 4 | Tests du routeur avec `curl -i` après `php init.php` : les 9 requêtes du tableau exécutées ; base réinitialisée après les essais | Comportement attendu de `POST /prets/3/retour` sur un prêt déjà rendu (409) et de `POST /equipements` / `GET /prets/3/retour` (405 et non 404) | Aucun écart entre attendu et obtenu ; `erreur()` arrête bien le script, la route est reconnue par le motif puis la méthode est refusée (405) |
| 23:17 | 5 | Expérience : base déplacée temporairement dans `public/` et `DB_FILE` adapté ; `GET /pret.sqlite` → 200 (fichier SQLite brut) ; `GET /src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` → 404 ; base remise dans `data/` et `DB_FILE` rétabli | Comprendre pourquoi un fichier hors de `public/` n'est pas servi | Le serveur intégré ne sert que ce qui est sous `public/` ; tout le reste passe par le routeur et renvoie 404. Base et configuration vérifiées restaurées (`data/pret.sqlite`, `DB_FILE = RACINE . '/data/pret.sqlite'`) |
| 23:35 | 6 | Défi C réalisé : journalisation dans `public/index.php` via `register_shutdown_function` (date, méthode, chemin, code HTTP) vers `data/acces.log` ; `data/*.log` ajouté au `.gitignore` | Capturer aussi les réponses qui terminent par `exit` (404, 405, 303) | Utilisation du shutdown function : il s'exécute après `repartir()` même quand `erreur()` ou `rediriger()` fait `exit` ; code récupéré avec `http_response_code()` ; testé sur 200, 404, 405, 303 et 409 |

### Partie 1.1 · Observation de la requête

- **Ce qui change selon l'adresse** : le **chemin** (`/`, `/equipements`, `/equipements/3`, `/n-importe-quoi`) et la **chaîne de requête** (`q=cam` uniquement pour `/equipements/3?q=cam`) ; l'**URI** change aussi puisqu'elle contient le chemin et la requête.
- **Ce qui reste identique** : la **méthode HTTP** (`GET` pour les quatre visites) et le type de réponse (`text/plain`). Quel que soit le chemin, c'est toujours le même fichier `public/index.php` qui est exécuté : c'est le point d'entrée unique.

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : sans `rtrim`, `/equipements/` est conservé tel quel et ne correspond pas à la route `/equipements` (deux chemins différents) ; avec `rtrim`, la barre finale est retirée et `/equipements/` devient `/equipements`, tandis que `/` reste `/` grâce au cas particulier. On passe `public/` comme racine du serveur pour que seuls les fichiers de `public/` soient exposés (le point d'entrée `index.php`) : le code source (`src/`), les gabarits (`templates/`), la base (`data/`) et la configuration restent hors de portée du navigateur.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : l'opérateur `...` (splat) déploie un tableau en arguments séparés : `$action(...array_map('intval', $trouve))` appelle la fonction avec chaque paramètre capturé converti en entier (par exemple `action_detail(3)`). On distingue 404 et 405 pour être exact : 404 signifie que le chemin demandé n'existe pas, 405 que le chemin existe mais pas avec cette méthode HTTP (par exemple `POST /equipements` alors que seule `GET` est prévue). Convertir les paramètres en entiers à cet endroit garantit que les identifiants capturés par l'expression régulière sont bien des nombres avant d'arriver dans les actions (et évite les chaînes inattendues).

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier PHP est accessible directement depuis le navigateur : `public/index.php` (le point d'entrée unique). Chaque ancienne page dupliquait l'en-tête, la navigation et le pied de page (désormais une seule fois dans `templates/layout.php`), la connexion à la base et les fonctions d'aide (`src/db.php`, `src/helpers.php`), ainsi que la structure de validation et d'affichage ; tout cela est maintenant écrit une seule fois, les pages n'étant plus que des gabarits alimentés par les actions.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : seuls les fichiers publics (point d'entrée, CSS, images) doivent être placés dans `public/` ; les fichiers de configuration, mots de passe, clés, journaux et bases de données doivent rester en dehors de la racine web (dans `src/`, `data/`, etc.), idéalement avec des droits limités, car tout fichier sous `public/` peut être téléchargé directement par URL. La base ne doit être accessible que via le code PHP qui la lit, jamais exposée comme fichier statique.

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 — page d'accueil (`Accueil | Prêt de matériel`) | Oui (200 attendu) |
| `GET /equipements/` | 200 — liste des équipements (barre finale retirée par `rtrim`) | Oui (200 attendu) |
| `GET /equipements/3?q=x` | 200 — fiche RP-003 (la query string est ignorée par la route) | Oui (200 attendu) |
| `GET /equipements/999` | 404 — « Cet équipement n'existe pas. » | Oui (404 attendu) |
| `GET /equipements/abc` | 404 — « Page introuvable. » (aucune route ne correspond) | Oui (404 attendu) |
| `POST /equipements` | 405 — « Méthode non autorisée pour cette adresse. » | Oui (405 attendu) |
| `GET /prets/3/retour` | 405 — route prévue uniquement en POST | Oui (405 attendu) |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 — « Ce prêt a déjà été rendu. » (après un premier POST en 303 vers `/equipements/2`) | Oui (409 attendu) |
| `GET /index.php` | 404 — « Page introuvable. » (chemin `/index.php` non routé) | Oui (404 attendu) |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `GET /pret.sqlite` → **200**, le serveur renvoie directement le fichier SQLite (20 480 octets, en-tête `SQLite format 3`), donc le navigateur le télécharge ou l'affiche en binaire au lieu de passer par PHP.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : les trois répondent **404** (page d'erreur du routeur), car ces chemins ne se trouvent pas dans `public/` et ne correspondent à aucune route.
- **Explication du risque** : le serveur intégré sert directement tout fichier présent dans le dossier racine (`public/`). En plaçant la base dans `public/`, n'importe qui peut télécharger tout le contenu de la base (équipements, prêts, noms et e-mails des emprunteurs) par une simple URL. En gardant `src/`, `templates/`, `data/` hors de `public/`, ces fichiers ne sont pas exposés et seul `public/index.php` est exécuté.
- **Règle d'architecture retenue** : seuls les fichiers destinés au navigateur (point d'entrée, CSS, images publiques) vont dans `public/` ; le code source, les gabarits, les fichiers de configuration (mots de passe, clés), les journaux et la base de données restent en dehors de la racine web, dans des dossiers non accessibles par URL.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1.3 · Niveau 1 (guidé) — configuration et connexion PDO
- **Essai seul avant le prompt (durée, résultat)** : reprise de `inc/db.php` de la séance 2 et recherche du bon chemin pour `DB_FILE` dans `seance-03/`
- **Prompt envoyé** : vérifier la configuration `src/config.php` et la connexion `src/db.php` pour la base SQLite
- **Réponse retenue (résumé)** : `RACINE` vaut `dirname(__DIR__)` (racine de `seance-03/`), `DB_FILE` vaut `RACINE . '/data/pret.sqlite'`, et `connecter()` garde une seule connexion PDO par requête grâce à `static $pdo`
- **Réponse rejetée ou modifiée, avec la raison** : première version avec `const RACINE = __DIR__ . '/..'` rejetée après observation : le chemin obtenu contenait `src/../data/pret.sqlite` (mauvaise manipulation de `RACINE` pour construire `DB_FILE`) ; remplacée par `define('RACINE', dirname(__DIR__))` pour obtenir un chemin propre vers `seance-03/data/pret.sqlite`
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur `config.php` et `db.php`, affichage de `DB_FILE` (`.../seance-03/data/pret.sqlite`), deux appels à `connecter()` renvoient la même instance PDO et la requête `SELECT COUNT(*) FROM equipements` renvoie 4
- **Apprentissage (une phrase, avec vos mots)** : une constante de chemin mal construite peut pointer vers la mauvaise base ou donner un chemin trompeur ; il faut toujours vérifier le chemin réel avant de tester les requêtes.

### Échange n° 2

- **Partie / niveau** : Partie 2.1 · Niveau 1 (guidé) — table des routes et expressions régulières
- **Essai seul avant le prompt (durée, résultat)** : écriture du motif avec `(\d+)` dans `#^/equipements/(\d+)$#` et constat que la route fonctionne sur `/equipements/3`
- **Prompt envoyé** : demander l'aide sur la différence entre `(\d+)` et `(\d)` sans le `+`, et pourquoi `(\d+)` a fonctionné
- **Réponse retenue (résumé)** : `\d` désigne un chiffre ; sans quantificateur il capture exactement un chiffre, alors que `\d+` capture un ou plusieurs chiffres consécutifs (le `+` signifie « une fois ou plus »). Avec `(\d+)`, `/equipements/3` capture bien `3` et `/equipements/12` capturerait `12`
- **Réponse rejetée ou modifiée, avec la raison** : aucune ; le `(\d+)` était déjà présent dans le code testé et n'a pas été remplacé
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur `routes.php`, test de `/equipements/3` (capture `3`), `/equipements/abc` (aucune route) et `/prets/12/retour` (capture `12`)
- **Apprentissage (une phrase, avec vos mots)** : le `+` change le sens du motif : `\d` seul n'accepte qu'un chiffre unique, tandis que `\d+` accepte un ou plusieurs chiffres, ce qui explique pourquoi `/equipements/3` correspond et pourquoi les identifiants à plusieurs chiffres sont aussi gérés.

### Échange n° 3

- **Partie / niveau** : Partie 4 · Niveau 2 — tests du routeur et codes attendus
- **Essai seul avant le prompt (durée, résultat)** : tests `curl -i` réalisés sur les 9 requêtes ; deux codes interrogés : `POST /equipements` et `GET /prets/3/retour`
- **Prompt envoyé** : demander l'aide pour comprendre pourquoi `POST /equipements` et `GET /prets/3/retour` répondent 405 et non 404
- **Réponse retenue (résumé)** : le routeur teste d'abord le motif du chemin (`preg_match`) et marque `$chemin_connu = true` ; si le chemin correspond mais que la méthode diffère, il renvoie **405** (méthode non autorisée). `POST /equipements` correspond au motif `#^/equipements$#` prévu seulement en GET ; `GET /prets/3/retour` correspond au motif `#^/prets/(\d+)/retour$#` prévu seulement en POST. Ce n'est que lorsqu'aucun motif ne correspond que le routeur renvoie 404
- **Réponse rejetée ou modifiée, avec la raison** : aucune ; les codes obtenus en test étaient déjà conformes (405 pour les deux)
- **Vérification effectuée (documentation, test, relecture du code)** : `curl -i` sur `POST /equipements` → 405, `GET /prets/3/retour` → 405, `GET /equipements/abc` → 404, `GET /equipements/999` → 404, second `POST /prets/3/retour` → 409 ; lecture de `src/router.php` pour confirmer l'ordre des contrôles
- **Apprentissage (une phrase, avec vos mots)** : 404 et 405 ne veulent pas dire la même chose : le chemin peut exister dans la table des routes mais refuser la méthode utilisée, et c'est le rôle du routeur de distinguer les deux.

### Échange n° 4

- **Partie / niveau** : Partie 5 · Niveau 2 — expérience « exposer la base »
- **Essai seul avant le prompt (durée, résultat)** : déplacement de `data/pret.sqlite` dans `public/` et adaptation de `DB_FILE`, puis question sur ce que le serveur allait réellement exposer
- **Prompt envoyé** : demander une analyse du déplacement temporaire de la base de données dans `public/` et des risques que cela représente
- **Réponse retenue (résumé)** : le serveur intégré sert directement tout fichier présent sous `public/` ; `GET /pret.sqlite` renvoie donc la base brute en 200, tandis que `GET /src/db.php`, `/templates/layout.php` et `/data/pret.sqlite` répondent 404 car ils sont hors de `public/` et passent par le routeur. Il faut ensuite remettre la base dans `data/` et rétablir `DB_FILE`
- **Réponse rejetée ou modifiée, avec la raison** : aucune ; l'expérience a confirmé que seul un fichier placé dans `public/` est téléchargeable directement, ce qui justifie de garder la base hors de la racine web
- **Vérification effectuée (documentation, test, relecture du code)** : `curl` sur `/pret.sqlite` (200, 20 480 octets, en-tête `SQLite format 3`), `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` (404) ; contrôle final de `DB_FILE` et de l'emplacement `data/pret.sqlite`
- **Apprentissage (une phrase, avec vos mots)** : déplacer temporairement un fichier sensible dans `public/` montre concrètement qu'il devient accessible par URL ; la base et la configuration doivent rester hors de la racine web.

### Échange n° 5

- **Partie / niveau** : Partie 6 · Niveau 3 (défi C) — journal d'accès et documentation d'un système d'audit
- **Essai seul avant le prompt (durée, résultat)** : recherche sur la façon de récupérer le code HTTP final d'une requête PHP et de reproduire un système d'`auditlog` proche de celui utilisé en Java Spring Boot
- **Prompt envoyé** : demander une documentation d'un système de journalisation/audit en PHP actuel, équivalent à un `auditlog` Spring Boot, avec récupération de la date, de la méthode, du chemin et du code de réponse
- **Réponse retenue (résumé)** : utiliser `register_shutdown_function` dans `public/index.php`, qui s'exécute à la fin de la requête même après `exit` ; dans le callback, récupérer `date('Y-m-d H:i:s')`, `$_SERVER['REQUEST_METHOD']`, `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` et `http_response_code()`, puis écrire la ligne dans `data/acces.log` avec `file_put_contents(..., FILE_APPEND | LOCK_EX)`
- **Réponse rejetée ou modifiée, avec la raison** : une journalisation placée uniquement après `repartir()` a été écartée car elle ne s'exécute pas quand `erreur()` ou `rediriger()` font `exit` ; le `register_shutdown_function` couvre 200, 404, 405, 303 et 409
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur `public/index.php`, tests `curl` sur 10 requêtes (200, 404, 405, 303, 409), relecture des lignes du fichier `data/acces.log`, ajout de `data/*.log` au `.gitignore`, base réinitialisée et fichier de test supprimé
- **Apprentissage (une phrase, avec vos mots)** : en PHP, une fonction de fin de requête (`register_shutdown_function`) permet de journaliser comme un auditlog Spring Boot, y compris les réponses qui interrompent le script par `exit`.

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `405 : Méthode non autorisée pour cette adresse.404 : Page introuvable.` (double affichage sur `POST /equipements`) | `erreur()` affichait le message mais ne quittait pas la fonction, donc `repartir()` continuait vers l'erreur 404 | Ajout de `exit;` dans `erreur()` après l'affichage | Toujours arrêter le script après l'envoi d'une réponse d'erreur |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : **C — Journal d'accès**
- **Démarche suivie** : dans `public/index.php`, enregistrement d'une fonction de fin de requête avec `register_shutdown_function` qui récupère la date (`date('Y-m-d H:i:s')`), la méthode (`$_SERVER['REQUEST_METHOD']`), le chemin (`parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`) et le code de réponse (`http_response_code()`), puis ajoute une ligne au format `date méthode chemin code` dans `data/acces.log` avec `file_put_contents(..., FILE_APPEND | LOCK_EX)`. Le dossier `data/` est créé si besoin et `data/*.log` est ignoré par git.
- **Justification des choix (IA / expérience personnelle)** : j'avais déjà mis en place une journalisation de type `auditlog` dans un projet Java Spring Boot avec le même système de récupération des informations de requête (date, méthode, chemin, code de réponse) et une écriture en ajout dans un fichier ; je reprends ici la même logique en PHP. J'ai choisi `register_shutdown_function` parce que certaines réponses (`erreur()` et `rediriger()`) se terminent par `exit` : la fonction s'exécute quand même et permet de logger les codes 404, 405, 303 et 409, pas seulement les 200.
- **Résultat** (captures dans `journal/seance-03/capture/`) : captures des tests enregistrées (`accueil-1280.png`, `equipements-1280.png`, `equipements-filtre-1280.png`, `detail-1280.png`, `formulaire-1280.png`, `erreur-404-equipement-1280.png`, `erreur-404-route-1280.png`, versions mobiles 360 px, et `tests-curl.txt` avec les codes 200/404/405/303/409 et l'extrait de `data/acces.log`). Après tests, `data/acces.log` contient bien une ligne par requête, par exemple :
  `2026-12-23 20:19:57 GET / 200`, `... GET /equipements/999 404`, `... POST /equipements 405`, `... POST /prets/3/retour 303`, `... POST /prets/3/retour 409`, `... GET /index.php 404`. Base réinitialisée et journal de test supprimé après vérification.
- **Limites constatées** : le fichier `data/acces.log` n'est pas encore soumis à rotation et peut grossir indéfiniment ; la chaîne de requête (`?q=...`) et l'adresse IP ne sont pas journalisées ; le fichier doit rester hors de `public/` pour ne pas être téléchargeable.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

Le point d'entrée unique (front controller) est un seul fichier PHP, `public/index.php`, qui reçoit toutes les requêtes et décide, grâce à une table de routes, quelle action exécuter selon la méthode HTTP et le chemin. Il résout le problème de la séance 2 où chaque page (`liste.php`, `detail.php`, `formulaire.php`) était appelée directement et répétait la connexion à la base, l'inclusion du gabarit, l'échappement et les contrôles ; il permet aussi d'avoir des adresses lisibles sans `.php`.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

Parce que le serveur intégré est lancé avec `php -S localhost:8000 -t public` : `public/` est la racine web, donc seuls les fichiers qui s'y trouvent sont servis ou exécutés. Le code source (`src/`), les gabarits (`templates/`), la configuration et la base (`data/`) restent en dehors et ne sont pas accessibles directement par URL.

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

`$_SERVER['REQUEST_URI']` contient le chemin demandé suivi éventuellement de la chaîne de requête (par exemple `/equipements/3?q=cam`). On isole le chemin avec `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`, puis on retire la barre finale avec `rtrim($chemin, '/')` en gardant `/` pour la racine (fonction `chemin_courant()`).

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

404 (Not Found) signifie qu'aucun chemin ne correspond à une route : la ressource demandée n'existe pas. 405 (Method Not Allowed) signifie que le chemin existe dans la table des routes mais pas pour la méthode HTTP utilisée (par exemple `POST /equipements` alors que la route est prévue en GET).

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

`ob_start()` ouvre une mise en tampon de sortie : le HTML du gabarit est capturé au lieu d'être envoyé directement au navigateur. `ob_get_clean()` récupère ce HTML dans la variable `$contenu` et vide le tampon ; `vue()` peut ensuite l'insérer dans `templates/layout.php` autour du contenu, avec le même en-tête et le même pied de page pour toutes les pages.

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

1. Toutes les actions et fonctions d'aide sont des fonctions globales, sans classes ni espaces de noms : leurs noms peuvent entrer en conflit et il n'y a pas de regroupement clair des responsabilités.
2. Les requêtes SQL, la validation et la logique métier sont mélangées dans `src/actions.php` (par exemple `action_enregistrer` fait à la fois validation, SQL et transaction), ce qui rend le code plus difficile à tester et à maintenir.

---

## 9\. Bilan

- **Une notion maintenant claire** : le point d'entrée unique et le routage (table de routes, méthode HTTP, chemin, 404/405), avec la séparation actions / gabarits / helpers.
- **Une notion encore floue** : le fonctionnement exact de `register_shutdown_function` et de `ob_start()`/`ob_get_clean()` dans tous les cas de figure (notamment quand le script se termine par `exit`).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-03/src/helpers.php` — `extract($donnees, EXTR_SKIP);` dans `vue()`.
- **Part du travail assistée par l'IA** (estimation en %) : 30 %.
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. Les actions et fonctions d'aide sont des fonctions globales, sans classes ni espaces de noms. 2\. Les requêtes SQL sont écrites directement dans `src/actions.php`, au milieu de la logique applicative. 3\. La validation des données et la préparation de l'affichage restent mélangées dans les actions, sans structure orientée objet.
- **Question à poser en début de séance 4** :


### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/capture/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé
