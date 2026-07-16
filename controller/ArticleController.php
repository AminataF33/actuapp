<?php

require_once __DIR__ . '/../model/Article.php';
require_once __DIR__ . '/../model/Categorie.php';

class ArticleController
{
    private Article $articleModel;
    private Categorie $categorieModel;

    public function __construct(PDO $pdo)
    {
        $this->articleModel = new Article($pdo);
        $this->categorieModel = new Categorie($pdo);
    }

    # Action : liste des articles (page d'accueil), éventuellement filtrée par catégorie.
     
    public function liste(): void
    {
        // 1. Intercepter la requête de l'utilisateur
        $categorieActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

        // 2. Appeler le modèle
        $categories = $this->categorieModel->getAll();
        $articles = $categorieActive > 0
            ? $this->articleModel->getByCategorie($categorieActive)
            : $this->articleModel->getAll();

        // Titre de la section affichée
        $libelleActif = 'Les dernières actualités';
        foreach ($categories as $c) {
            if ((int) $c['id'] === $categorieActive) {
                $libelleActif = 'Actualités : ' . $c['libelle'];
            }
        }

        // 3. Rediriger vers la vue adéquate
        require __DIR__ . '/../view/liste.php';
    }

    # Action : détail d'un article.
    public function detail(): void
    {
        // 1. Intercepter la requête de l'utilisateur
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        // 2. Appeler le modèle
        $article = $this->articleModel->getById($id);

        // Article inexistant : retour à l'accueil
        if ($article === null) {
            header('Location: index.php');
            exit;
        }

        $categories = $this->categorieModel->getAll();

        // 3. Rediriger vers la vue adéquate
        require __DIR__ . '/../view/article.php';
    }
}
