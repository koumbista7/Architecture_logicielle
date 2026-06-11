<?php
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="<?php echo $base; ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header class="header">
    <div class="container">
        <div class="logo">
            <i class="fas fa-newspaper"></i>
            <h1>MGLSI <span>News</span></h1>
        </div>
        <nav class="nav">
            <a href="<?php echo $base; ?>/index.php" class="active">Accueil</a>
            <a href="<?php echo $base; ?>/index.php?action=add" id="openNewArticleBtn">+ Nouvel article</a>
        </nav>
    </div>
</header>

<?php echo $content; ?>

<footer class="footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> MGLSI News - Tous droits réservés</p>
        <p>Plateforme d'actualités MVC développée pour la gestion de contenu news</p>
    </div>
</footer>
<script src="<?php echo $base; ?>/script.js"></script>
</body>
</html>
