# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005832 |
| **Nom et prénom** | RAKOTOMALALA Niriantsoa Serge Antonio |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2 h |
| **Dépôt public** | https://github.com/AntonioRak54/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Ajout des competences Apres seance |
| **Système et version de PHP** | Manjaro Linux — PHP 8.5.12 (extension `pdo_sqlite` activée via `/etc/php/conf.d/20-sqlite.ini`) |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20:54 | 1 | `schema.sql` complété (clés primaires, `UNIQUE`, `NOT NULL`, `DEFAULT 'Disponible'`, `REFERENCES equipements(id)`), `inc/db.php` (connexion `sqlite:`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`) et `init.php` (`exec`, `fetchColumn`) ; `php init.php` lancé deux fois : « Base créée : 4 équipements » ; `data/pret.sqlite` créé et ignoré par `.gitignore` | Extension `pdo_sqlite` installée mais non chargée au départ | Ajout de `extension=pdo_sqlite` et `extension=sqlite3` dans `/etc/php/conf.d/20-sqlite.ini`, vérifié avec `php -m` ; `DROP TABLE IF EXISTS` permet de relancer `init.php` sans erreur |
| 20:57 | 2 | `liste.php` alimenté par la base : `query(...)->fetchAll()`, affichage échappé avec `e()`, pastilles de couleur selon l'état, message si la liste est vide, liens `detail.php?id=(int)` | Aucune | Requête SQL simple et échappement systématique de toutes les valeurs affichées |
| 21:03 | 3 | `formulaire.php` : page unique GET/POST, liste des équipements disponibles lue en base, présélection par `?equipement=`, validation serveur (nom, e-mail, dates, disponibilité), alertes regroupées et valeurs conservées, transaction `INSERT` du prêt + `UPDATE` de l'état à « Prêté », redirection 303 vers `detail.php?id=...` | Liens `.html` de la séance 1 et absence de validation serveur dans l'ancien formulaire | Liens passés en `.php`, validation centralisée dans un tableau `$erreurs`, requêtes préparées et `e()` sur toutes les valeurs ; tests notés en section 3 |
| 21:15 | 4 | `detail.php` : identifiant reçu en GET et validé, requêtes préparées pour l'équipement et son historique trié par date décroissante, date de retour effective affichée, erreur 404 si identifiant invalide ou inexistant, bouton « Emprunter » seulement si l'équipement est disponible avec présélection | Aucune | `filter_var` avec `FILTER_VALIDATE_INT` et `min_range` puis `http_response_code(404)` ; `ORDER BY date_sortie DESC, id DESC` |
| 21:29 | 5 | `inc/header.php` et `inc/footer.php` créés avec titre `$titrePage` et lien actif `$pageActive` variables ; `index.php`, `liste.php`, `detail.php` et `formulaire.php` utilisent `require` pour ces deux fichiers | Éviter de casser la navigation et le rendu Bootstrap en factorisant | Variables définies avant chaque `require`, includes placés aux mêmes endroits que l'ancien code dupliqué ; comptage des lignes identiques noté dans les questions |
| 21:37 | 6 | Expérience A : recherche `q` sur la désignation dans `liste.php` d'abord construite par concaténation, testée avec `' OR '1'='1`, puis corrigée en requête préparée. Expérience B : nom d'emprunteur affiché sans `e()` dans `detail.php` avec `<script>alert('XSS')</script>`, puis échappement remis ; base réinitialisée après les essais | Comprendre pourquoi la requête préparée ne protège pas l'affichage HTML | Requête préparée pour le SQL et `e()` (`htmlspecialchars`) pour tout affichage ; résultats détaillés en section 4 |
| 21:45 | 7 | Défi B réalisé : recherche complète dans `liste.php` sur la désignation (`q`) et l'état (`etat`), combinables, avec requête préparée et paramètres nommés | Aucune | Construction dynamique du `WHERE` avec `LIKE :q` et `etat = :etat`, état validé contre une liste blanche de trois valeurs |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : la première fois, `init.php` crée les tables et insère les 4 équipements et les 3 prêts. La seconde fois, `DROP TABLE IF EXISTS` supprime les tables puis les recrée, donc la base repart de zéro (les prêts ajoutés entre-temps disparaissent). `PDO::ERRMODE_EXCEPTION` fait que PDO lance une exception quand une requête ou la connexion échoue au lieu de renvoyer `false` sans rien dire, ce qui aide à voir et corriger les erreurs. Le fichier `.sqlite` n'est pas versionné parce que c'est un fichier de données local recréé par `init.php` : le versionner créerait des conflits et on ne veut pas partager ces données.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= $x ?>` est un raccourci d'écriture pour `<?php echo $x; ?>`, ça affiche la valeur de la même façon. `(int)` force `$eq['id']` à être un entier avant de le mettre dans le lien : ça garantit un identifiant numérique propre et évite d'injecter du texte dans l'URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : après l'enregistrement, le serveur répond par une redirection 303 vers `detail.php?id=...`. En actualisant, le navigateur refait donc un GET sur la page de détail, pas un nouvel envoi du formulaire : aucun doublon n'est créé. Sans redirection, le POST serait renvoyé à chaque F5 et le même prêt serait enregistré plusieurs fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : avant la factorisation, il y avait 31 lignes strictement identiques entre `liste.php`, `detail.php` et `formulaire.php` (environ 44 lignes de gabarit par page en comptant l'en-tête, la navbar et le pied de page) ; en tout, une centaine de lignes dupliquées sur les pages. `include` inclut le fichier et continue avec un avertissement s'il est absent ; `require` arrête le script avec une erreur fatale s'il est absent (je l'utilise pour les fichiers essentiels comme `db.php`, `header.php` et `footer.php`). Ce qui est fragile avec les variables partagées, c'est qu'elles sont dans la portée globale : l'include dépend de variables définies avant lui, et un oubli ou un nom qui se répète peut casser la page sans qu'on le voie tout de suite.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, une requête préparée ne suffit pas à elle seule. Elle protège contre l'injection SQL, mais pas contre le XSS : si on affiche un nom contenant du HTML sans l'échapper, le navigateur l'interprète. L'échappement HTML (`htmlspecialchars` via `e()`) protège l'affichage mais pas le SQL. Les deux protections ne sont pas interchangeables : il faut une requête préparée pour toute valeur envoyée en SQL et l'échappement pour tout texte affiché.

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | 5 messages d'alerte : nom obligatoire, e-mail invalide, équipement à choisir, date de sortie obligatoire, date de retour obligatoire ; aucun prêt enregistré | Oui |
| E-mail invalide | Message « L'adresse e-mail n'est pas valide. » ; les valeurs saisies (nom, remarques, dates) restent dans le formulaire | Oui |
| Retour antérieur à la sortie | Message « La date de retour prévue ne peut pas être antérieure à la date de sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Réponse 303 vers `detail.php?id=3` ; prêt de Jean sur RP-003 enregistré ; l'équipement passe à l'état « Prêté » (pastille orange) | Oui |
| Actualisation (F5) après enregistrement | Le navigateur recharge `detail.php?id=3` en GET ; le prêt n'est pas recréé | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Envoi de l'identifiant 2 (déjà prêté) ou 4 (en panne) refusé avec « Cet équipement n'est plus disponible. » ; aucune modification en base | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";` (exécutée avec `$pdo->query($sql)->fetchAll()`)
- **Recherche normale** (valeur saisie et résultat) : `Vid` → renvoie l'équipement VP-001 (Vidéoprojecteur).
- **Recherche `' OR '1'='1`** : requête obtenue `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference` ; résultat affiché : les 4 équipements (VP-001, PC-014, RP-003, CA-007). Explication : le `'` ferme la chaîne SQL, donc `LIKE '%'` est toujours vrai et le `OR` neutralise le filtre de recherche.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference'); $requete->execute([':q' => '%' . $q . '%']);`
- **Résultat après correction** : avec la même valeur `' OR '1'='1`, la requête préparée ne trouve aucun équipement et la page affiche « Aucun équipement » ; la valeur est traitée comme du texte, pas comme du SQL.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` dans la liste de l'historique de `detail.php` (au lieu de `<?= e($pret['emprunteur']) ?>`).
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur (prêt inséré sur l'équipement VP-001).
- **Comportement observé dans la page** : la balise `<script>alert('XSS')</script>` apparaît telle quelle dans le code HTML envoyé par `detail.php?id=1` ; dans un navigateur, le script est exécuté et affiche l'alerte.
- **Explication** : le nom saisi vient de l'utilisateur et n'est pas échappé, donc le navigateur l'interprète comme du code HTML/JavaScript au lieu de l'afficher comme du texte.
- **Correction appliquée et résultat** : remise de `<?= e($pret['emprunteur']) ?>` ; après rechargement, le texte affiché est `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;`, la balise est visible en texte et n'est pas exécutée. Base réinitialisée ensuite avec `php init.php`.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 · Niveau 1 (guidé) — page liste alimentée par la base
- **Essai seul avant le prompt** (durée, résultat) : reprise du tableau statique de la séance 1 et repérage des champs à afficher
- **Prompt envoyé** : remplacer le tableau statique de `liste.php` par une requête PDO et afficher les états avec des pastilles de couleur
- **Réponse retenue** (résumé) : `query(...)->fetchAll()`, affichage échappé avec `e()`, badges `text-bg-success/warning/danger`, lien `detail.php?id=(int)`, message si la liste est vide
- **Réponse rejetée ou modifiée**, avec la raison : état affiché via un tableau associatif de classes plutôt qu'une série de conditions répétées
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : `php -l`, chargement de `liste.php` avec les 4 équipements, test du message de liste vide et de la recherche
- **Apprentissage** (une phrase, avec vos mots) : une requête PDO renvoie un tableau de lignes et il faut échapper chaque valeur avant de l'afficher.

### Échange n° 2

- **Partie / niveau** : Parties 4 et 5 · Niveau 2 (semi-guidé) — page détail et factorisation `include`
- **Essai seul avant le prompt** : `detail.php` et repérage des blocs HTML répétés entre les pages
- **Prompt envoyé** : page détail avec historique et erreur 404, puis création de `inc/header.php` et `inc/footer.php` avec titre et lien actif variables
- **Réponse retenue** : `filter_var` pour l'identifiant, `ORDER BY date_sortie DESC, id DESC`, bouton « Emprunter » seulement si disponible, `require` des includes dans toutes les pages
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : `detail.php?id=1`, `?id=999` et `?id=abc` (404), navigation et rendu Bootstrap vérifiés sur les 4 pages
- **Apprentissage** : factoriser l'en-tête et le pied de page évite les oublis, mais il faut définir les variables avant l'include.

### Échange n° 3

- **Partie / niveau** : Partie 6 · Niveau 2 (semi-guidé) — expériences de sécurité
- **Essai seul avant le prompt** : préparation des valeurs de test `' OR '1'='1` et `<script>alert("XSS")</script>`
- **Prompt envoyé** : ajouter la recherche sur la désignation, reproduire l'injection SQL et le XSS, puis corriger
- **Réponse retenue** : concaténation temporaire pour la démonstration, correction par `prepare()`/`execute()`, remise de `e()` pour le XSS
- **Réponse rejetée ou modifiée** : garder la concaténation dans le code final, écartée pour des raisons de sécurité
- **Vérification effectuée** : requête obtenue et résultat avant/après correction, test du script injecté avant/après échappement, détails en section 4
- **Apprentissage** : requête préparée et échappement HTML protègent deux choses différentes et ne sont pas interchangeables.

### Échange n° 4

- **Partie / niveau** : Partie 7 · Niveau 3 (défi B) — choix du défi et besoin
- **Essai seul avant le prompt** : relecture de la Partie 6 et réflexion sur les filtres à ajouter à la recherche
- **Prompt envoyé** : analyser le défi B avec une recherche sur la désignation et l'état combinables
- **Réponse retenue** : ajout d'un champ `q` et d'une liste `etat` (Disponible, Prêté, En panne) dans le formulaire GET de `liste.php`
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : le formulaire envoie bien `q` et `etat` en GET vers `liste.php`
- **Apprentissage** : un défi se construit à partir d'une fonctionnalité déjà présente, ici la recherche de la Partie 6.

### Échange n° 5

- **Partie / niveau** : Partie 7 · Niveau 3 (défi B) — requête préparée et liste blanche
- **Essai seul avant le prompt** : réflexion sur la façon de combiner plusieurs filtres sans casser la requête préparée
- **Prompt envoyé** : donne moi le code dynamique du `WHERE` avec des paramètres nommés pour la désignation et l'état
- **Réponse retenue** : base `WHERE 1 = 1`, ajout de `designation LIKE :q` et `etat = :etat` seulement si les filtres sont remplis ; état validé contre une liste blanche de trois valeurs
- **Réponse rejetée ou modifiée** : aucune ; concaténation exclue dès le départ
- **Vérification effectuée** : relecture du code et contrôle que tous les paramètres passent par `execute()`
- **Apprentissage** : un `WHERE` dynamique reste sûr si les valeurs sont liées et si les colonnes ou états utilisés sont limités par une liste blanche.

### Échange n° 6

- **Partie / niveau** : Partie 7 · Niveau 3 (défi B) — affichage et formulaire de recherche
- **Essai seul avant le prompt** : adaptation du tableau Bootstrap existant pour accueillir les filtres
- **Prompt envoyé** : intégrer le champ de recherche et la liste d'états au-dessus du tableau de `liste.php`
- **Réponse retenue** : formulaire `row g-2` avec champ `q`, sélecteur `etat` qui conserve la valeur choisie et bouton « Rechercher » ; message « Aucun équipement » si aucun résultat
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : affichage correct aux largeurs 360, 768 et 1280 px
- **Apprentissage** : un formulaire de filtre simple en GET permet de recharger la liste sans perdre l'état des filtres.

### Échange n° 7

- **Partie / niveau** : Partie 7 · Niveau 3 (défi B) — tests fonctionnels de la recherche
- **Essai seul avant le prompt** : préparation des requêtes à tester pour chaque filtre
- **Prompt envoyé** : vérifier la recherche seule, le filtre d'état seul et la combinaison des deux
- **Réponse retenue** : tests de `liste.php?q=Vid`, `liste.php?etat=En+panne` et de la combinaison des deux filtres
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : `q=Vid` renvoie VP-001, `etat=En+panne` renvoie CA-007, la combinaison filtre correctement
- **Apprentissage** : tester chaque filtre séparément puis ensemble permet de repérer plus vite une erreur dans le `WHERE`.

### Échange n° 8

- **Partie / niveau** : Partie 7 · Niveau 3 (défi B) — sécurité et captures responsive
- **Essai seul avant le prompt** : reprise de la valeur d'injection de la Partie 6
- **Prompt envoyé** : vérifier que l'injection SQL est neutralisée et générer les captures responsive
- **Réponse retenue** : recherche `' OR '1'='1` testée sur la liste filtrée, aucune donnée ne remonte ; captures 360, 768 et 1280 px de `liste.php`, `formulaire.php` et `detail.php`
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : test de l'injection neutralisée, captures enregistrées dans `journal/seance-02/capture/`
- **Apprentissage** : reprendre les mêmes tests de sécurité sur chaque nouvelle fonctionnalité permet de vérifier qu'aucune faille n'a été réintroduite.

### Échange n° 9

- **Partie / niveau** : Partie 7 · Niveau 3 (défi B) — documentation du journal et vérifications finales
- **Essai seul avant le prompt** : relecture des sections du journal restant à compléter
- **Prompt envoyé** : remplir la section 7 (défi), les bilans et la checklist, puis vérifier le fonctionnement de l'ensemble
- **Réponse retenue** : section 7 renseignée avec la démarche, le résultat et les limites ; auto-évaluation finale et bilan complétés ; `php init.php` et `php -l` relancés
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : captures présentes, `.sqlite` ignoré par `.gitignore`, toutes les pages répondent correctement, journal relu
- **Apprentissage** : documenter ce qui a été testé et ses limites fait partie intégrante du travail, pas seulement le code.

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `PDOException: could not find driver` (connexion SQLite impossible) | L'extension `pdo_sqlite` était installée mais commentée dans `/etc/php/php.ini` | Création de `/etc/php/conf.d/20-sqlite.ini` avec `extension=pdo_sqlite` et `extension=sqlite3`, puis contrôle avec `php -m` | Vérifier les extensions PHP avec `php -m` avant de commencer |
| Aucune autre erreur PHP ou SQL bloquante | Code testé avec `php -l` et via le serveur local | — | Continuer à tester chaque page après modification |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — Recherche complète
- **Démarche suivie** : ajout dans `liste.php` d'un formulaire GET avec un champ `q` (recherche sur la désignation) et une liste `etat` (Disponible, Prêté, En panne). La requête est construite dynamiquement avec `WHERE 1 = 1`, `designation LIKE :q` et `etat = :etat` ; les paramètres sont liés par `execute()`. L'état reçu est validé contre une liste blanche avant d'être utilisé.
- **Résultat** (captures dans `journal/seance-02/capture/`) : `liste.php?q=Vid` renvoie VP-001 ; `liste.php?etat=En+panne` renvoie CA-007 ; les deux filtres se combinent ; la recherche `' OR '1'='1` ne renvoie rien. Captures 360, 768 et 1280 px de `liste.php`, `formulaire.php` et `detail.php` enregistrées dans `journal/seance-02/capture/`.
- **Limites constatées** : la recherche `LIKE` ne gère pas les accents ni la ponctuation, il n'y a ni tri par colonne ni pagination, et l'état est limité aux trois valeurs autorisées.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET place les données dans l'URL, elles sont visibles et rechargeables ; je l'utilise pour la recherche dans `liste.php?q=...&etat=...` et pour ouvrir `detail.php?id=...`. POST place les données dans le corps de la requête ; je l'utilise pour envoyer le formulaire de prêt dans `formulaire.php`.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**

Avec une requête préparée, la valeur est envoyée séparément du texte SQL et n'est jamais interprétée comme du code SQL. Avec une concaténation, l'utilisateur peut fermer la chaîne et ajouter ses propres instructions SQL, comme dans l'expérience A.

**3\. Rôle de `htmlspecialchars`, et faille évitée**

`htmlspecialchars` remplace les caractères spéciaux (`<`, `>`, `&`, guillemets) par des entités HTML avant l'affichage. Ça évite la faille XSS : le navigateur affiche le texte au lieu d'exécuter le HTML ou le JavaScript saisi.

**4\. Pourquoi rediriger après un POST réussi ?**

Pour transformer l'envoi en une redirection vers une page en GET : si l'utilisateur actualise avec F5, le formulaire n'est pas renvoyé et le prêt n'est pas enregistré deux fois.

**5\. Différence entre `include` et `require`**

`include` insère le fichier et continue avec un avertissement s'il est absent. `require` insère le fichier mais arrête le script avec une erreur fatale s'il est absent ; je l'utilise pour les fichiers indispensables comme `db.php`, `header.php` et `footer.php`.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

1. Le SQL, la logique PHP et le HTML sont mélangés dans le même fichier, ce qui complique la lecture et la maintenance.
2. Les variables partagées entre les includes sont globales et implicites : on peut les écraser ou en oublier une sans erreur claire.

---

## 9\. Bilan

- **Une notion maintenant claire** : les requêtes préparées PDO et l'échappement avec `htmlspecialchars`.
- **Une notion encore floue** : le fonctionnement complet des transactions dans des cas plus compliqués.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-02/formulaire.php` — `header('Location: detail.php?id=' . $equipementId, true, 303);`
- **Part du travail assistée par l'IA** (estimation en %) : 70 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1. SQL et HTML mélangés dans chaque page. 2. Variables globales partagées entre les includes. 3. Même structure de validation et de requêtes répétée dans plusieurs pages.
- **Question à poser en début de séance 3** : comment séparer proprement la logique PHP du HTML et éviter de répéter les requêtes et validations dans chaque page ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/capture/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé
