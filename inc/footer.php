<?php
?>
    </main>
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> MGLSI News - Tous droits réservés</p>
            <p>Plateforme d'actualités développée pour la gestion de contenu news</p>
        </div>
    </footer>
    <?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); ?>
    <script src="<?php echo $base; ?>/script.js"></script>
</body>
</html>
