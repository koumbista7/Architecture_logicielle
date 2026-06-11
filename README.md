Projet minimal MGLSI News

Installation locale (XAMPP):

1. Placer le dossier `mglsinews` dans `htdocs` de XAMPP (déjà fait ici).
2. Importer la base SQL fournie dans phpMyAdmin et vérifier que la base s'appelle `mglsi_news`.
3. Vérifier que l'utilisateur MySQL `mglsi_user` avec mot de passe `passer` existe et a les droits (ou modifier `inc/db.php`).
4. Démarrer Apache + MySQL via XAMPP.
5. Ouvrir dans le navigateur: http://localhost/mglsinews/

Fichiers importants:
- `index.php` : liste des articles
- `view.php` : détail d'un article
- `add.php` : formulaire d'ajout
- `inc/db.php` : configuration connexion DB
- `css/style.css` : styles
