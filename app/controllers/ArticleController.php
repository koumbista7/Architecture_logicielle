<?php

class ArticleController {
    private $articleModel;
    private $categorieModel;

    public function __construct() {
        $this->articleModel = new Article();
        $this->categorieModel = new Categorie();
    }

    public function index() {
        $articles = $this->articleModel->getAll();
        $stats = [
            'total_articles' => count($articles),
            'total_categories' => $this->categorieModel->getCount(),
            'top_category' => $this->categorieModel->getTop()
        ];
        $categories = $this->categorieModel->getAll();

        return $this->render('index', [
            'articles' => $articles,
            'categories' => $categories,
            'stats' => $stats
        ]);
    }

    public function view($id) {
        $article = $this->articleModel->getById($id);
        if (!$article) {
            return $this->render('error', ['message' => 'Article non trouvé']);
        }
        return $this->render('view', ['article' => $article]);
    }

    public function add() {
        $categories = $this->categorieModel->getAll();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $categorie = (int)($_POST['categorie'] ?? 0);

            if ($titre === '') {
                $errors[] = 'Le titre est requis.';
            }
            if ($contenu === '') {
                $errors[] = 'Le contenu est requis.';
            }

            if (empty($errors)) {
                $categorie = $categorie > 0 ? $categorie : null;
                if ($this->articleModel->create($titre, $contenu, $categorie)) {
                    header('Location: index.php');
                    exit;
                } else {
                    $errors[] = 'Erreur lors de l\'enregistrement.';
                }
            }
        }

        return $this->render('add', [
            'categories' => $categories,
            'errors' => $errors,
            'post' => $_POST
        ]);
    }

    private function render($view, $data = []) {
        extract($data);
        ob_start();
        include __DIR__ . "/../views/$view.php";
        $content = ob_get_clean();

        ob_start();
        include __DIR__ . "/../views/layout.php";
        return ob_get_clean();
    }
}
