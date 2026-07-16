<?php
# POINT D'ENTREE UNIQUE 
require_once 'config.php';
require_once 'controller/ArticleController.php';

$controller = new ArticleController($pdo);

$action = $_GET['action'] ?? 'liste';

match ($action) {
    'article' => $controller->detail(),
    default   => $controller->liste(),
};
