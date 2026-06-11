<?php
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<section class="hero">
    <div class="container">
        <h2>Bienvenue sur MGLSI News</h2>
        <p>Restez informé des dernières actualités sportives, politiques, éducatives et sanitaires</p>
    </div>
</section>

<section class="dashboard">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-newspaper"></i>
                <div class="stat-info">
                    <span class="stat-value"><?php echo $stats['total_articles']; ?></span>
                    <span class="stat-label">Articles</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-tags"></i>
                <div class="stat-info">
                    <span class="stat-value"><?php echo $stats['total_categories']; ?></span>
                    <span class="stat-label">Catégories</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <div class="stat-info">
                    <span class="stat-value"><?php echo htmlspecialchars($stats['top_category']['libelle'] ?? '-'); ?></span>
                    <span class="stat-label">Top catégorie</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="filters-bar">
        <div class="categories-filter">
            <button class="filter-btn active" data-category="all">Toutes</button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-category="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['libelle']); ?></button>
            <?php endforeach; ?>
        </div>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Rechercher par titre ou contenu...">
        </div>
    </div>

    <div class="articles-grid" id="articlesGrid">
        <?php foreach ($articles as $article): ?>
            <div class="article-card" data-category="<?php echo htmlspecialchars($article['categorie'] ?: '0'); ?>">
                <div class="article-header">
                    <span class="article-category"><?php echo htmlspecialchars($article['categorie'] ?: 'Sans catégorie'); ?></span>
                    <h3 class="article-title"><?php echo htmlspecialchars($article['titre']); ?></h3>
                    <div class="article-date"><i class="fas fa-clock"></i> <?php echo htmlspecialchars($article['dateCreation']); ?></div>
                </div>
                <div class="article-content">
                    <p class="article-excerpt"><?php echo htmlspecialchars(mb_substr($article['contenu'], 0, 220)); ?><?php if (mb_strlen($article['contenu']) > 220) echo '...'; ?></p>
                    <a href="<?php echo $base; ?>/index.php?action=view&id=<?php echo $article['id']; ?>" class="read-more">Lire la suite</a>
                    <div class="full-content" style="display:none;">
                        <?php echo htmlspecialchars($article['contenu']); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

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
