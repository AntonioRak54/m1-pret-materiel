# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005832 |
| **Nom et prénom** | RAKOTOMALALA Niriantsoa Serge Antonio |
| **Date** | 21/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/AntonioRak54/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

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
|  | 6 |  |  |  |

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


---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `<td>` en double et `</table>` manquant dans `liste.html` | Balises recopiées trop vite lors de l'ajout des lignes | Suppression du `<td>` en double, ajout de `</table>`, passage en `lang="fr"` | Relire chaque ligne du tableau et fermer chaque balise ouverte |
| Validateur W3C indisponible (HTTP 503) | Service momentanément en erreur | Contrôle local avec un parseur HTML Python | Réessayer plus tard et garder un contrôle local |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :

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

> `<head>`: 

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

**4\. Différence entre `container` et `container-fluid`**

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

**6\. Intérêt et coût d'un framework CSS**

---

## 7\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-01/` du dépôt public  
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [ ] Sources placées dans `seance-01/`, commits poussés  
- [ ] Tag `seance-01` créé et poussé
