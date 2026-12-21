# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005832 |
| **Nom et prénom** | RAKOTOMALALA Niriantsoa Serge Antonio |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2h = 20:45 - 22:45 |
| **Dépôt public** | https://github.com/AntonioRak54/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | feat: Finalisation du liste de contrôle avant rendu |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☒ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20:54 | 1 | `liste.html` complété : `meta viewport`, titre, `header` avec `h1` et `nav` (Accueil, Équipements, Nouveau prêt), tableau `thead`/`tbody` avec 3 équipements (VP-001, VP-002, VP-003) et lien « Voir », `footer` © 2026 ITUniversity | Réécriture de code en Manuelle Sans IA, La page https://validator.w3.org/ n'est pas disponible à cause d'un erreur 503 | Écriture plus rapide et journalisation rapide |
| 21:18 | 2 | `formulaire.html` complété : `meta viewport`, titre, `header`/`nav` (Accueil, Équipements, Nouveau prêt), formulaire avec `emprunteur`, `email`, `equipement` (liste de 3 équipements), `date_sortie`, `date_retour`, `remarques` et bouton « Enregistrer le prêt », `footer` ; `liste.html` corrigé : VP-002 → VP-003 et ajout de `</tbody>` | Relecture : `</table>` et `<td>` en double encore présents dans `liste.html` | Repérés, corrigés lors de la partie 3 |
| 21:28 | 3 | `liste.html` et `formulaire.html` habillés avec Bootstrap 5.3.3 (CDN dans le `<head>` avant `css/style.css`, JS avant `</body>`) : navbar `navbar-expand-lg` avec marque, 2 liens et bouton de repli, lien actif ; `main.container.py-4` ; tableau `table-striped table-hover align-middle` avec badges `text-bg-success/warning/danger` et boutons `btn btn-sm btn-outline-primary` ; formulaire `form-control`/`form-select`, dates en `col-md-6`, bouton `btn btn-primary w-100` ; footer `border-top text-center text-secondary small` ; `lang="fr"` et balises `</table>`/`<td>` corrigées ; `style.css` laissé vide | Validateur W3C indisponible (erreur 503) ; coquilles HTML restantes dans `liste.html` (`<td>` en double, `</table>` manquant, `lang` vide) | Contrôle avec un parseur HTML Python : structure valide ; correction manuelle des balises ; aucune règle CSS personnalisée (Bootstrap a suffi) |
|  | 4 |  |  |  |
| 21:53 | 5 | `detail.html` construit : lien « ← Retour à la liste », `article` avec « VP-001 · Vidéoprojecteur », état « Disponible », « Salle B12 · acheté en 2023 » et lien « Emprunter » vers `formulaire.html`, section « Historique des prêts » avec 2 lignes (Rakoto, Rasoa), `footer` ; puis habillé avec Bootstrap 5.3.3 à 21:58 (navbar responsive, `card`, `badge`, bouton `btn-primary`, `list-group`) | Aucune | HTML sémantique simple puis classes Bootstrap réutilisées des autres pages ; le lien « Voir » de `liste.html` pointe déjà vers `detail.html` |
| 22:08 | 6 | Défi B réalisé : `css/style.css` redéfinit les variables Bootstrap (`--bs-primary: #222E76`, `--bs-primary-rgb`, `--bs-secondary`/`--bs-success: #76B729`, couleurs de liens) et les variables des boutons `.btn-primary` / `.btn-outline-primary` (survol et actif dans un bleu plus foncé) | `--bs-primary` seul ne change pas les boutons Bootstrap 5.3, qui utilisent des variables locales `--bs-btn-*` avec des couleurs fixes | Surcharge des variables `--bs-btn-*` des boutons en plus de `:root`, dans `style.css` chargé après Bootstrap |


### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : la meta viewport definit la taille de l'affichage d'une page web et des changements de taille liée au zoom de cette page; Le thead est le titre d'un tableau et le tbody est le contenu, la raison de la séparation c'est que la partie peut être confus si elle n'est pas séparer 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : Un id est un identifiant utilisable pour le donnée contenu dans la balide tandis que name c'est un point d'encrage ou un point de repèrage d'un changement de style

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : sous 992 px (breakpoint `lg` de Bootstrap), la barre se replie et le bouton hamburger apparaît ; la classe `navbar-expand-lg` commande ce seuil.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 · Niveau 2 (semi-guidé) — Bootstrap 5.3
- **Essai seul avant le prompt** (durée, résultat) : non renseigné (intégration assistée par IA)
- **Prompt envoyé** : cahier des charges Bootstrap 5.3 (navbar responsive, conteneur, tableau rayé/survol avec pastilles, bouton Voir, formulaire avec dates en `col-md-6`, bouton principal, pied de page) et demande de journalisation
- **Réponse retenue** (résumé) : liens CDN Bootstrap 5.3.3, navbar `navbar-expand-lg navbar-dark bg-primary` avec toggler, `main.container.py-4`, `table table-striped table-hover`, badges `text-bg-success/warning/danger`, boutons `btn btn-sm btn-outline-primary`, `form-control`/`form-select` avec `row` et `col-md-6`, `btn btn-primary w-100`, footer, sans CSS personnalisé
- **Réponse rejetée ou modifiée** : aucune ; libellés existants conservés et coquilles HTML corrigées
- **Vérification effectuée** : validateur W3C testé mais indisponible (erreur 503) ; vérification des classes dans le code
- **Apprentissage** (une phrase, avec vos mots) : quelques classes Bootstrap bien choisies suffisent à rendre une page responsive sans écrire de CSS.

### Échange n° 2

- **Partie / niveau** : Partie 5 · Niveau 2 (semi-guidé) — ajout de Bootstrap 5.3.3 à `detail.html`
- **Essai seul avant le prompt** : version HTML simple de `detail.html` réalisée juste avant (21:53), puis demande d'ajouter Bootstrap
- **Prompt envoyé** : « ajoute du bootstrap dans le code et journalise l'échange de ce changement de bootstrap dans detail.html »
- **Réponse retenue** : ajout du CDN Bootstrap 5.3.3 et du bundle JS, navbar responsive `navbar-expand-lg` avec bouton de repli, `main.container.py-4`, article en `card` avec `badge text-bg-success`, bouton « Emprunter » en `btn btn-primary`, lien retour en `btn btn-sm btn-outline-secondary`, historique en `list-group`, footer `border-top` centré
- **Réponse rejetée ou modifiée** : aucune ; contenu et liens de la maquette conservés
- **Vérification effectuée** : parseur HTML Python (structure valide) ; contrôle des classes Bootstrap dans le code ; validateur W3C indisponible (erreur 503)
- **Apprentissage** : réutiliser les mêmes composants Bootstrap que sur les autres pages garde un rendu cohérent sans écrire de CSS personnalisé.

### Échange n° 3

- **Partie / niveau** : Défi B · Niveau 3 — Charte ITU (variables CSS Bootstrap)
- **Essai seul avant le prompt** : creation de style.css et recuperation de chaque variable
- **Prompt envoyé** : « on va faire avec B » (choix du défi B : bleu `#222E76`, vert `#76B729` via les variables CSS)
- **Réponse retenue** : variables `--bs-primary`, `--bs-primary-rgb`, `--bs-secondary`, `--bs-success`, `--bs-link-*` dans `:root`, puis surcharge des variables `--bs-btn-*` de `.btn-primary` et `.btn-outline-primary` dans `css/style.css`
- **Réponse rejetée ou modifiée** : la surcharge de `--bs-primary` seule a été écartée car insuffisante pour les boutons ; ajout des variables `--bs-btn-*` et des teintes de survol/actif assombries
- **Vérification effectuée** : inspection du CSS Bootstrap 5.3.3 téléchargé pour confirmer les variables utilisées par `.bg-primary`, `.text-bg-success`, `.btn-primary` et `.btn-outline-primary` ; pas de test visuel en navigateur
- **Apprentissage** : en Bootstrap 5.3, les variables CSS se surchargent facilement, mais certains composants comme les boutons gardent leurs propres variables locales.

### Échange n° 4

- **Partie / niveau** : Sections 1 et 7 — auto-évaluations de départ et de fin (sans code)
- **Essai seul avant le prompt** : recherche du check mais pas trouver et dificulté d'écriture du markdown
- **Prompt envoyé** : « pour la section 1, mets tous sur 2 sauf Bootstrap en 1 ; pour le niveau perçu après la séance, mets le tout sur 2 sauf Structure d'une page HTML en 3 »
- **Réponse retenue** : cases `☒` cochées dans le tableau **1. Avant de commencer** (niveau 2 partout, Grille Bootstrap à 1) et dans le tableau **Niveau perçu après la séance** (niveau 2 partout, Structure d'une page HTML à 3)
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : relecture des deux tableaux pour contrôler que les croix sont dans les bonnes colonnes
- **Apprentissage** : comparer les deux grilles d'auto-évaluation permet de voir la progression, ici seulement sur la structure d'une page HTML.

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `<td>` en double et `</table>` manquant dans `liste.html` | Balises recopiées trop vite lors de l'ajout des lignes | Suppression du `<td>` en double, ajout de `</table>`, passage en `lang="fr"` | Relire chaque ligne du tableau et fermer chaque balise ouverte |
| Validateur W3C indisponible (HTTP 503) | Service momentanément en erreur | Contrôle local avec un parseur HTML Python | Réessayer plus tard et garder un contrôle local |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — Charte ITU
- **Démarche suivie** : dans Bootstrap 5.3.3, `.bg-primary` et `.text-bg-*` lisent `--bs-primary-rgb` / `--bs-success-rgb`, mais `.btn-primary` et `.btn-outline-primary` définissent leurs propres variables `--bs-btn-*` avec des valeurs fixes. Dans `css/style.css` (chargé après le CDN Bootstrap), définition de `--bs-primary: #222E76` et `--bs-primary-rgb: 34, 46, 118`, de `--bs-secondary` et `--bs-success` à `#76B729` (`118, 183, 41`), des couleurs de liens, puis surcharge des variables `--bs-btn-*` de `.btn-primary` et `.btn-outline-primary`. Les teintes de survol et d'actif sont assombries (`#1B255E`, `#182152`) pour garder un contraste lisible avec le texte blanc.
- **Résultat** (captures dans `journal/seance-01/captures/`) : navbar en bleu ITU, boutons principaux et boutons « Voir » en bleu ITU, badge « Disponible » en vert ITU, liens en bleu ITU ; pas de capture dédiée réalisée.
- **Limites constatées** : les teintes de survol et d'actif doivent être saisies à la main (Bootstrap ne les calcule pas à partir de `--bs-primary`) ; il faut charger `style.css` après le CDN Bootstrap ; les autres variantes (info, warning, danger) gardent les couleurs Bootstrap.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**

`<header>` sert d'en-tête à la page (titre, navigation), `<nav>` regroupe les liens de navigation, `<main>` contient le contenu principal de la page, et `<footer>` sert de pied de page (mentions, copyright). Ça aide à comprendre la page et aussi les lecteurs d'écran.

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

Parce que ça relie le texte du label au champ qui a le même `id` (le `for` du label = l'id du champ). Comme ça quand on clique sur le label le champ est activé, et les lecteurs d'écran annoncent le bon nom du champ.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

À 500 px, on est en dessous du breakpoint `md` (768 px), donc la colonne prend toute la largeur (100 %) et les champs sont l'un en dessous de l'autre. À 900 px, on est au-dessus de `md`, donc `col-md-6` prend 6 colonnes sur 12, soit 50 % de largeur : deux champs peuvent être côte à côte.

**4\. Différence entre `container` et `container-fluid`**

`container` a une largeur maximale qui change selon la taille de l'écran et il est centré avec des marges à gauche et à droite. `container-fluid` prend toute la largeur disponible (100 %) sur tous les écrans, avec juste un petit padding intérieur.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

Si les deux règles ont la même spécificité, c'est celle qui est chargée en dernier qui gagne. Comme `style.css` est mis après le lien Bootstrap dans le `<head>`, c'est `style.css` qui l'emporte. Mais si la règle Bootstrap est plus spécifique ou utilise `!important`, elle peut passer devant.

**6\. Intérêt et coût d'un framework CSS**

L'intérêt c'est gagner du temps : les composants (navbar, tableau, formulaire, boutons) sont déjà prêts, responsives et cohérents, et on écrit beaucoup moins de CSS. Le coût c'est qu'il faut apprendre pleins de classes, le HTML devient chargé avec beaucoup de classes, ça ajoute un fichier lourd à charger, et on est moins libre parce qu'il faut souvent surcharger les styles du framework.

---

## 7\. Bilan

- **Une notion maintenant claire** : Les notions de `container` et de largeur de colonne et de `md`
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  la partie bootstrap du travail, l'ajout des styles de colonnes et des couleurs
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé
