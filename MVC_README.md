# MGLSI News - Version MVC

Plateforme d'actualités utilisant le pattern MVC (Model-View-Controller) avec PHP.

## Structure du projet

```
mglsinews/
├── public/              # Point d'entrée web (document root)
│   ├── index.php        # Front controller (routeur principal)
│   ├── css/
│   │   └── style.css
│   └── script.js
├── app/
│   ├── models/          # Modèles de données
│   │   ├── Database.php # Connexion BD (Singleton)
│   │   ├── Article.php  # Modèle Article
│   │   └── Categorie.php # Modèle Categorie
│   ├── controllers/     # Contrôleurs
│   │   └── ArticleController.php # Gestion des actions
│   └── views/           # Templates
│       ├── layout.php   # Gabarit principal
│       ├── index.php    # Liste des articles
│       ├── add.php      # Formulaire d'ajout
│       └── view.php     # Détail d'un article
└── config/              # Configuration (futures routes)
```

## Installation

### 1. Base de données

Importer le dump SQL fourni dans phpMyAdmin :
- Base: `mglsi_news`
- Tables: `Article`, `Categorie`

### 2. Configuration

Modifier les identifiants MySQL dans `app/models/Database.php` si nécessaire :
```php
$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = '';
$dbName = 'mglsi_news';
```

### 3. Web Server (XAMPP)

Placer le dossier `mglsinews` dans le document root de XAMPP.

**Point d'accès important**: Utiliser le dossier `public/` comme racine web.

Options:
- **Option A**: Configurer un VirtualHost qui pointe vers `mglsinews/public/`
- **Option B**: Accéder via: `http://localhost/mglsinews/public/index.php`

## Utilisation

### Routes disponibles

- `http://localhost/mglsinews/public/` → Liste des articles (accueil)
- `http://localhost/mglsinews/public/?action=view&id=1` → Détail d'un article
- `http://localhost/mglsinews/public/?action=add` → Formulaire d'ajout d'article

### Actions

Le contrôleur `ArticleController` gère les actions:
- `index` : Affiche tous les articles avec stats et filtres
- `view` : Affiche le détail d'un article
- `add` : Affiche le formulaire et traite l'ajout

## Architecture MVC

### Models (`app/models/`)

**Database.php** 
- Singleton pour la connexion MySQL
- Gère la connexion et l'échappement des chaînes

**Article.php**
- `getAll()` : Récupère tous les articles
- `getById($id)` : Un article spécifique
- `create($titre, $contenu, $categorie)` : Crée un article
- `update($id, ...)` : Modifie un article
- `delete($id)` : Supprime un article
- `getStats()` : Statistiques (total, récents)

**Categorie.php**
- `getAll()` : Liste des catégories
- `getById($id)` : Une catégorie
- `getCount()` : Nombre total
- `getTop()` : Catégorie avec le plus d'articles

### Controllers (`app/controllers/`)

**ArticleController.php**
- `index()` : Action accueil
- `view($id)` : Action détail
- `add()` : Action formulaire (GET/POST)
- `render($view, $data)` : Rend une vue avec layout

### Views (`app/views/`)

Chaque vue reçoit des variables du contrôleur via `extract($data)`.

- `layout.php` : Gabarit global (header, footer, CSS/JS)
- `index.php` : Affichage de la grille d'articles
- `add.php` : Formulaire d'ajout
- `view.php` : Détail d'un article

### Front Controller (`public/index.php`)

- Autoload des classes
- Routing simple basé sur query string `?action=`
- Instanciation du contrôleur
- Gestion des erreurs

## Améliorations futures

- [ ] Suppression et édition d'articles
- [ ] Authentification admin
- [ ] Protection CSRF tokens
- [ ] Validation côté serveur renforcée
- [ ] Pagination
- [ ] Tri avancé
- [ ] API REST pour AJAX

## Notes de sécurité

- Entrées utilisateur échappées avec `htmlspecialchars()`
- Requêtes préparées (prepared statements) pour les requêtes DB
- Pas de eval() ou code dynamique
- À ajouter: CSRF tokens, rate limiting, input validation renforcée

---

**Auteur**: MGLSI News  
**Version**: 1.0 MVC  
**Année**: 2024
