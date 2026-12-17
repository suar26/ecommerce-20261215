# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19 |
| Date du TD | 15/12/2026 |
| Dépôt Git (URL) | https://github.com/suar26/ecommerce-20261215 |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | a08f840 (à mettre à jour au rendu final) |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/suar26/ecommerce-20261215 |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | MANAGNAZY | Soaraza | ETU005029 | smanagnazy@gmail.com | suar26 |
| 2 | RAHARINANDRIANINA | Njara Hafaliana Marinah | ETU005028 | marinahp25s@gmail.com | Njara-Marinah |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Soaraza | Claude.ai | terminé | c557a60, 8c2b1dd, ec723c8 |
| 1 | Table `categorie`, menu issu de la base | Marinah | PDF, Claude.ai | terminé | eeab56f, b44307a |
| 2 | Table `produit`, liste des produits d'une catégorie | Soaraza | PDF | terminé | À COMPLÉTER (voir `git log`) |
| 3 | Fiche produit | Marinah | PDF, Claude.ai | terminé | a08f840 |
| 4 | Backoffice : ajout et liste | | | à faire | |
| 5 | Backoffice : modification | | | à faire | |
| 6 | Backoffice : suppression, photos multiples | | | à faire | |
| 7 | CRUD catégorie, validations | | | à faire | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 15:00 | 15:30 | Soaraza MANAGNAZY | 0 | Installation de FlightPHP, mise en place du layout, du header et du footer, réarrangement des dossiers | `app/views/partials/header.php`, `app/views/partials/footer.php` | `c557a60`, `8c2b1dd`, `ec723c8` | OK |
| 15/12/2026 | 15:15 | 16:30 | Marinah RAHARINANDRIANINA | 1 | Création de la table `categorie`, du script `schema.sql` et de `data/shop.db`, écriture de `liste_categories()` | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php` | `eeab56f`, `b44307a` | OK |
| À COMPLÉTER | | | Soaraza MANAGNAZY | 2 | Table `produit`, liste des produits d'une catégorie | À COMPLÉTER | À COMPLÉTER | OK |
| À COMPLÉTER | | | Marinah RAHARINANDRIANINA | 3 | Fiche produit : bannière, image, étoiles, description, Total qui varie avec la quantité, ajout de `quantity.js` dans le layout | `app/views/fiche.php`, `app/views/layout.php`, `data/shop.db` | `a08f840` | OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** À COMPLÉTER
- **Auteur :** Marinah RAHARINANDRIANINA
- **Outil et modèle :** Claude (claude.ai)
- **Étape concernée :** 0
- **Objectif visé :** Comprendre la commande d'installation de FlightPHP

**Prompt envoyé :**

```text
Flight php avec SQLite
Que veut dire la commande 
composer require flightphp/core
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Composer télécharge le paquet Flight dans `vendor/`, l'ajoute à `composer.json` et `composer.lock`, et génère `vendor/autoload.php`. Avec SQLite, il n'y a rien de plus à installer, il suffit de se connecter avec PDO.

**Utilisation de la réponse :** À COMPLÉTER (`utilisée telle quelle` / `utilisée après modification` / `rejetée`)

- **Modifications faites par l'étudiant et raison :** À COMPLÉTER
- **Vérification :** À COMPLÉTER
- **Fichier(s) et commit concernés :** `composer.json`, `composer.lock`, `vendor/` ; commit `c557a60`
- **Explication personnelle :** À COMPLÉTER avec tes propres mots

### Prompt n° 2

- **Date et heure :** À COMPLÉTER
- **Auteur :** Marinah RAHARINANDRIANINA
- **Outil et modèle :** Claude (claude.ai)
- **Étape concernée :** 1
- **Objectif visé :** Être guidée pas à pas pour créer la table `categorie`

**Prompt envoyé :**

```text
| 1 | Table `categorie`, menu issu de la base | | | | |
Accompagne moi dans cette étape
```

**Réponse de l'IA (résumé) :**

> Écriture de `sql/schema.sql` (création de la table `categorie` et insertion de 3 catégories), création de `data/shop.db` avec `sqlite3`, vérification avec un `SELECT`, puis fonction PHP `liste_categories()`.

**Utilisation de la réponse :** À COMPLÉTER

- **Modifications faites par l'étudiant et raison :** À COMPLÉTER
- **Vérification :** `sqlite3 data/shop.db "SELECT * FROM categorie;"` puis affichage du menu dans le navigateur, avec une catégorie de test ajoutée directement dans la base
- **Fichier(s) et commit concernés :** `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php` ; commits `eeab56f`, `b44307a`
- **Explication personnelle :** À COMPLÉTER avec tes propres mots

### Prompt n° 3

- **Date et heure :** À COMPLÉTER
- **Auteur :** Marinah RAHARINANDRIANINA
- **Outil et modèle :** Claude (claude.ai)
- **Étape concernée :** 3
- **Objectif visé :** Adapter le template `single-product.html` en vue `fiche.php`

**Prompt envoyé :**

```text
Voici, le template, adapte le
```

(accompagné du code HTML de `single-product.html` et de mon `fiche.php`)

**Réponse de l'IA (résumé) :**

> Ajout de la bannière du haut, correction du chemin de l'image (`/assets/images/` devant le nom du fichier) et ajout d'un petit script JavaScript pour recalculer le Total selon la quantité.

**Utilisation de la réponse :** À COMPLÉTER

- **Modifications faites par l'étudiant et raison :** À COMPLÉTER
- **Vérification :** Test dans le navigateur sur `/produit/1`
- **Fichier(s) et commit concernés :** `app/views/fiche.php` ; commit `a08f840`
- **Explication personnelle :** À COMPLÉTER avec tes propres mots

### Prompt n° 4

- **Date et heure :** À COMPLÉTER
- **Auteur :** Marinah RAHARINANDRIANINA
- **Outil et modèle :** Claude (claude.ai)
- **Étape concernée :** 3
- **Objectif visé :** Comprendre pourquoi un script JavaScript est nécessaire pour le Total

**Prompt envoyé :**

```text
le js là, j'y comprends rien pourquoi on le fait
```

**Réponse de l'IA (résumé) :**

> PHP n'agit qu'au chargement de la page. Pour réagir à un clic sur `+` ou `-`, il faut du JavaScript, qui tourne dans le navigateur. Le script multiplie le prix par la quantité et réécrit le Total. Il a été expliqué morceau par morceau.

**Utilisation de la réponse :** À COMPLÉTER

- **Modifications faites par l'étudiant et raison :** À COMPLÉTER
- **Vérification :** Test des boutons `+` et `-` dans le navigateur
- **Fichier(s) et commit concernés :** `app/views/fiche.php` ; commit `a08f840`
- **Explication personnelle :** À COMPLÉTER avec tes propres mots

### Prompt n° 5

- **Date et heure :** À COMPLÉTER
- **Auteur :** Marinah RAHARINANDRIANINA
- **Outil et modèle :** Claude (claude.ai)
- **Étape concernée :** 3
- **Objectif visé :** Débloquer les boutons `+` et `-` de la quantité

**Prompt envoyé :**

```text
pourquoi le - et + à côté ne fonctionne pas et le chiffre n'augment même pas
```

(accompagné du code de `fiche.php`)

**Réponse de l'IA (résumé) :**

> Le résultat de `grep -n "script" app/views/layout.php` a montré que `quantity.js` n'était pas chargé. La ligne `<script src="/assets/js/quantity.js"></script>` a été ajoutée dans `layout.php`, après jQuery.

**Utilisation de la réponse :** À COMPLÉTER

- **Modifications faites par l'étudiant et raison :** À COMPLÉTER
- **Vérification :** Rechargement de `/produit/1` : la quantité augmente avec `+`
- **Fichier(s) et commit concernés :** `app/views/layout.php` ; commit `a08f840`
- **Explication personnelle :** À COMPLÉTER avec tes propres mots

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Marinah | 0 | À COMPLÉTER | c557a60 |
| 2 | Marinah | 1 | À COMPLÉTER | eeab56f, b44307a |
| 3 | Marinah | 3 | À COMPLÉTER | a08f840 |
| 4 | Marinah | 3 | À COMPLÉTER | a08f840 |
| 5 | Marinah | 3 | À COMPLÉTER | a08f840 |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 15/12/2026 | Marinah | 1 | `Parse error near line 3: table categorie already exists` | La table existait déjà dans `data/shop.db` | Recréer la base à partir du script, avec `DROP TABLE IF EXISTS` en début de `schema.sql` | IA (Claude) |
| À COMPLÉTER | Marinah | 3 | Les boutons `+` et `-` ne faisaient rien | `quantity.js` n'était pas chargé dans `layout.php` | Ajout de `<script src="/assets/js/quantity.js"></script>` après jQuery | IA (Claude) |
| À COMPLÉTER | Marinah | 3 | `erreur : impossible de tirer avec un rebasage : vous avez des modifications non indexées.` | Le journal modifié n'avait pas été ajouté ni commité avant `git pull --rebase` | Commiter tous les fichiers avant le `pull`, ou utiliser `--autostash` | IA (Claude) |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

Résultat intermédiaire (à refaire à la fin du TD) :

```text
4  suar26 <smanagnazy@mail.com>
2  Njara-Marinah <marinahp25s@gmail.com>
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | |
| 1 | oui | |
| 2 | oui | |
| 3 | oui | Une seule photo par produit pour l'instant (photos multiples à l'étape 6) |
| 4 | non | Pas encore commencée |
| 5 | non | Pas encore commencée |
| 6 | non | Pas encore commencée |
| 7 | non | Pas encore commencée |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées