<?php
require __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $categorie = (int)($_POST['categorie'] ?? 0);

    $errors = [];
    if ($titre === '') $errors[] = 'Le titre est requis.';
    if ($contenu === '') $errors[] = 'Le contenu est requis.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO Article (titre, contenu, categorie, dateCreation, dateModification) VALUES (?, ?, ?, NOW(), NOW())");
        $stmt->bind_param('ssi', $titre, $contenu, $categorie);
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Impossible d\'enregistrer l\'article.';
        }
    }
}

$cats = $mysqli->query('SELECT id, libelle FROM Categorie ORDER BY libelle');
?>
<div class="add-article-container">
    <div class="add-article-header">
        <h2>Publier un nouvel article</h2>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
            <?php foreach($errors as $err): ?>
                <li><?php echo e($err); ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo $base ?? ''; ?>/add.php">
        <div class="form-group">
            <label for="titre">Titre <span class="required">*</span></label>
            <input id="titre" class="input" type="text" name="titre" value="<?php echo e($_POST['titre'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="contenu">Contenu <span class="required">*</span></label>
            <textarea id="contenu" class="input" name="contenu" rows="10" required><?php echo e($_POST['contenu'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select id="categorie" class="input" name="categorie">
                <option value="0">-- Aucune --</option>
                <?php while($c = $cats->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>" <?php if(isset($_POST['categorie']) && $_POST['categorie']==$c['id']) echo 'selected'; ?>><?php echo e($c['libelle']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-actions">
            <a class="btn-secondary" href="<?php echo $base ?? ''; ?>/index.php">Annuler</a>
            <button type="submit" class="btn-primary">Publier l'article</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/inc/footer.php';
