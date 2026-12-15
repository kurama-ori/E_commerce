 Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19 A |
| Date du TD | 15-12-2026 |
| Dépôt Git (URL) | https://github.com/kurama-ori/E_commerce |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | 17:05 |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/kurama-ori/E_commerce.git  |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | Andriamalala|Magy Tsitoha | ETU004735 | andriamalalatsitoha@gmail.com | kurama-ori |
| 2 |RAZAFIMBELO|Anjarasoa Johan|ETU005042|anjarasoajohan11@gmail.com|JohanRAZA|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | ETU004735 | pdf TD-ecommerce, recherche google  | termine | |
| 1 | Table `categorie`, menu issu de la base |ETU005042|claude|termine| |
| 2 | Table `produit`, liste des produits d'une catégorie |ETU005042||en cours| |
| 3 | Fiche produit | ETU004735 | aide Ia avec la les erreur 500 | Termine |  |
| 4 | Backoffice : ajout et liste | ETU004735 | aide avec les redirection (IA) | Termine |  |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure : 16 : 30 **
- **Auteur :** Tsitoha
- **Outil et modèle : ChatGPT** 
- **Étape concernée : liste deroulant admin **
- **Objectif visé :resoudre eurreur 500  **

**Prompt envoyé :**

```text
# 500 Internal Server Error

### Call to undefined method App\Models\ProduitModel::listeCategories() (0)

\#0 /home/kurama/Images/examenS3/ecommerce/E_commerce/vendor/flightphp/core/flight/core/Dispatcher.php(344): App\Controllers\AdminController::ajoutForm() #1 /home/kurama/Images/examenS3/ecommerce/E_commerce/vendor/flightphp/core/flight/Engine.php(659): flight\core\Dispatcher->execute(Array, Array) #2 /home/kurama/Images/examenS3/ecommerce/E_commerce/vendor/flightphp/core/flight/core/FilteredCallable.php(52): flight\Engine->\_start() #3 /home/kurama/Images/examenS3/ecommerce/E_commerce/vendor/flightphp/core/flight/core/Dispatcher.php(105): flight\core\FilteredCallable->\_\_invoke() #4 /home/kurama/Images/examenS3/ecommerce/E_commerce/vendor/flightphp/core/flight/Engine.php(149): flight\core\Dispatcher->run('start', Array) #5 /home/kurama/Images/examenS3/ecommerce/E_commerce/vendor/flightphp/core/flight/Flight.php(122): flight\Engine->\_\_call('start', Array) #6 /home/kurama/Images/examenS3/ecommerce/E_commerce/public/index.php(14): Flight::\_\_callStatic('start', Array) #7 {main}

c est quoi le probleme ? 
```

**Réponse de l'IA (résumé en 2 à 5 lignes) : L'erreur signifie que la méthode listeCategories() n'existe pas dans ton fichier ProduitModel.php.**

> ...

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant

### Prompt n° 2

- **Date et heure :** 15/12/2026
- **Auteur :** ETU4735
- **Outil et modèle :** ChatGPT – GPT-6
- **Étape concernée :** Backoffice – ajout et liste des produits
- **Objectif visé :** Simplifier le contrôleur AdminController et corriger les erreurs rencontrées lors de l'affichage du backoffice.

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> 

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** 
  - `Template file not found` : le fichier `admin/layout.php` 
  - `Call to undefined method ProduitModel::listeCategories()` : 
- **Fichier(s) et commit concernés :** `AdminController.php`, `ProduitModel.php`, `app/views/admin/layout.php`.
- **Explication personnelle :** 

---

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation | Commit |
|---|---|---|---|---|
| 1 | ETU4735 | ajout | Erreur introuvable | 16:40 |
| 2 | ETU4735 | Backoffice : ajout et liste | Modifiée et adaptée |  |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème | Cause trouvée | Solution appliquée | Source utilisée |
|---|---|---|---|---|---|---|
| 15/12/2026 | ETU4735 | Backoffice | `Template file not found: app/views/admin/layout.php` | Fichier layout.php manquant | Création du fichier `admin/layout.php` | Chatgpt/Gemini |
| 15/12/2026 | ETU4735 | Ajout produit | `Call to undefined method App\Models\ProduitModel::listeCategories()` | Méthode absente dans le modèle | Ajout de la méthode `listeCategories()` dans ProduitModel | Chatgpt/Gemini |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

```text
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|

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
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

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

