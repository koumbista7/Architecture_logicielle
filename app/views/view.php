<?php
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<div class="container">
    <div class="article-detail" style="max-width: 900px; margin: 2.5rem auto; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.06);">
        <a href="<?php echo $base; ?>/index.php" style="color: #00b4d8; text-decoration: none; font-weight: 600; margin-bottom: 1rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Retour aux articles
        </a>
        <h1 style="font-size: 2rem; color: #1a2a3a; margin: 1rem 0;"><?php echo htmlspecialchars($article['titre']); ?></h1>
        <div style="display: flex; gap: 20px; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #e0e0e0;">
            <span style="background: #e0f7fa; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; color: #0077b6;">
                <?php echo htmlspecialchars($article['categorie'] ?: 'Sans catégorie'); ?>
            </span>
            <span style="color: #6c757d; font-size: 0.85rem;">
                <i class="fas fa-clock"></i> <?php echo htmlspecialchars($article['dateCreation']); ?>
            </span>
        </div>
        <div style="line-height: 1.8; color: #495057; font-size: 1rem;">
            <?php echo nl2br(htmlspecialchars($article['contenu'])); ?>
        </div>
    </div>
</div>
