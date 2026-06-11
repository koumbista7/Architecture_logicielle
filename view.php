<?php
require __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "Article introuvable";
    include __DIR__ . '/inc/footer.php';
    exit;
}

$stmt = $mysqli->prepare("SELECT a.titre,a.contenu,a.dateCreation,c.libelle FROM Article a LEFT JOIN Categorie c ON a.categorie=c.id WHERE a.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row) {
    echo "Article introuvable";
    include __DIR__ . '/inc/footer.php';
    exit;
}
?>
<article>
    <h2><?php echo e($row['titre']); ?></h2>
    <p class="meta"><?php echo e($row['libelle']); ?> - <?php echo e($row['dateCreation']); ?></p>
    <div class="content"><?php echo nl2br(e($row['contenu'])); ?></div>
</article>

<?php include __DIR__ . '/inc/footer.php';
