<?php
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<div class="add-article-container">
    <div class="add-article-header">
        <h2>Publier un nouvel article</h2>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
            <?php foreach ($errors as $err): ?>
                <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo $base; ?>/index.php?action=add">
        <div class="form-group">
            <label for="titre">Titre <span class="required">*</span></label>
            <input id="titre" class="input" type="text" name="titre" value="<?php echo htmlspecialchars($post['titre'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="contenu">Contenu <span class="required">*</span></label>
            <textarea id="contenu" class="input" name="contenu" rows="10" required><?php echo htmlspecialchars($post['contenu'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select id="categorie" class="input" name="categorie">
                <option value="0">-- Aucune --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if (isset($post['categorie']) && $post['categorie'] == $cat['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat['libelle']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <a class="btn-secondary" href="<?php echo $base; ?>/index.php">Annuler</a>
            <button type="submit" class="btn-primary">Publier l'article</button>
        </div>
    </form>
</div>
