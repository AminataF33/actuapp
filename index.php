<?php
require_once 'config.php';

   #1 MENU DYNAMIQUE
$categories = $pdo->query('SELECT id, libelle FROM Categorie ORDER BY id')->fetchAll();

# 2GET categorie
$categorieActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

# 3 RÉCUPÉRER LES ARTICLES 
if ($categorieActive > 0) {
    $requete = $pdo->prepare(
        'SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = :cat
         ORDER BY a.dateCreation DESC'
    );
    $requete->execute(['cat' => $categorieActive]);
} else {
    $requete = $pdo->query(
        'SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         ORDER BY a.dateCreation DESC'
    );
}
$articles = $requete->fetchAll();

$libelleActif = 'Les dernières actualités';
foreach ($categories as $c) {
    if ($c['id'] == $categorieActive) {
        $libelleActif = 'Actualités : ' . $c['libelle'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Polytech Actu</title>
  <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Actualités Polytechniciennes</h1>
  </header>

  <nav>
    <a href="index.php" class="<?= $categorieActive === 0 ? 'actif' : '' ?>">Accueil</a>
    <?php foreach ($categories as $cat): ?>
      <a href="index.php?categorie=<?= $cat['id'] ?>"
         class="<?= $categorieActive === (int) $cat['id'] ? 'actif' : '' ?>">
        <?= htmlspecialchars($cat['libelle']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <main>
    <h2 class="titre-section"><?= htmlspecialchars($libelleActif) ?></h2>

    <?php if (count($articles) === 0): ?>
      <p class="vide">Aucune actualité dans cette catégorie pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($articles as $article): ?>
      <a class="carte" href="article.php?id=<?= $article['id'] ?>">
        <span class="categorie"><?= htmlspecialchars($article['categorie']) ?></span>
        <h2><?= htmlspecialchars($article['titre']) ?></h2>
        <p><?= htmlspecialchars(mb_substr($article['contenu'], 0, 250)) ?>...</p>
      </a>
    <?php endforeach; ?>
  </main>

</body>
</html>
