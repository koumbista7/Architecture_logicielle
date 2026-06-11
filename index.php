<?php
require __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

// stats
$totalArticles = (int)$mysqli->query('SELECT COUNT(*) AS c FROM Article')->fetch_assoc()['c'];
$totalCategories = (int)$mysqli->query('SELECT COUNT(*) AS c FROM Categorie')->fetch_assoc()['c'];
$topCatRow = $mysqli->query("SELECT c.libelle, COUNT(*) AS cnt FROM Article a JOIN Categorie c ON a.categorie=c.id GROUP BY c.id ORDER BY cnt DESC LIMIT 1")->fetch_assoc();
$topCategory = $topCatRow ? $topCatRow['libelle'] : '-';

$cats = $mysqli->query('SELECT id, libelle FROM Categorie ORDER BY libelle');

$res = $mysqli->query("SELECT a.id,a.titre,a.dateCreation,a.contenu,c.libelle FROM Article a LEFT JOIN Categorie c ON a.categorie=c.id ORDER BY a.dateCreation DESC");
?>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h2>Bienvenue sur MGLSI News</h2>
        <p>Restez informé des dernières actualités sportives, politiques, éducatives et sanitaires</p>
    </div>
 </section>

<!-- Dashboard -->
<section class="dashboard">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-newspaper"></i>
                <div class="stat-info">
                    <span class="stat-value" id="totalArticles"><?php echo $totalArticles; ?></span>
                    <span class="stat-label">Articles</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-tags"></i>
                <div class="stat-info">
                    <span class="stat-value" id="totalCategories"><?php echo $totalCategories; ?></span>
                    <span class="stat-label">Catégories</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <div class="stat-info">
                    <span class="stat-value" id="topCategory"><?php echo e($topCategory); ?></span>
                    <span class="stat-label">Top catégorie</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Filters -->
    <div class="filters-bar">
        <div class="categories-filter">
            <button class="filter-btn active" data-category="all">Toutes</button>
            <?php while($c = $cats->fetch_assoc()): ?>
                <button class="filter-btn" data-category="<?php echo $c['id']; ?>"><?php echo e($c['libelle']); ?></button>
            <?php endwhile; ?>
        </div>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Rechercher par titre ou contenu...">
        </div>
    </div>

    <!-- Articles Grid -->
    <div class="articles-grid" id="articlesGrid">
        <?php while($row = $res->fetch_assoc()): ?>
            <div class="article-card" data-category="<?php echo $row['libelle'] ? $row['libelle'] : '0'; ?>">
                <div class="article-header">
                    <span class="article-category"><?php echo e($row['libelle'] ?: 'Sans catégorie'); ?></span>
                    <h3 class="article-title"><?php echo e($row['titre']); ?></h3>
                    <div class="article-date"><i class="fas fa-clock"></i> <?php echo e($row['dateCreation']); ?></div>
                </div>
                <div class="article-content">
                    <p class="article-excerpt"><?php echo e(mb_substr($row['contenu'],0,220)); ?><?php if(mb_strlen($row['contenu'])>220) echo '...'; ?></p>
                    <a href="#" class="read-more" data-id="<?php echo $row['id']; ?>">Lire la suite</a>
                    <div class="full-content" style="display:none;">
                        <?php echo e($row['contenu']); ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Article Modal -->
<div id="articleModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle"></h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <div class="modal-meta">
                <span class="modal-category" id="modalCategory"></span>
                <span class="modal-date" id="modalDate"></span>
            </div>
            <div class="modal-content-text" id="modalContent"></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/footer.php';
