<?php
// Front controller MVC

spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/../app/models/' . $class . '.php',
        __DIR__ . '/../app/controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

try {
    $controller = new ArticleController();
    $action = isset($_GET['action']) ? $_GET['action'] : 'index';

    switch ($action) {
        case 'index':
            echo $controller->index();
            break;
        case 'view':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            echo $controller->view($id);
            break;
        case 'add':
            echo $controller->add();
            break;
        default:
            echo $controller->index();
            break;
    }
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Erreur: ' . htmlspecialchars($e->getMessage());
}
