<?php
# VUE : Liste des articles
/** @var array<int,array{id:int|string,libelle:string}> $categories */
/** @var array<int,array{id:int|string,titre:string,contenu:string,categorie:string,dateCreation:string}> $articles */
/** @var int $categorieActive */
/** @var string $libelleActif */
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
      <a href="index.php?action=liste&amp;categorie=<?= $cat['id'] ?>"
         class="<?= $categorieActive === (int) $cat['id'] ? 'actif' : '' ?>">
        <?= htmlspecialchars($cat['libelle']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <main>
    <h2 class="titre-section"><?= htmlspecialchars($libelleActif) ?></h2>

    <?php if (empty($articles)): ?>
      <p class="vide">Aucune actualité dans cette catégorie pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($articles as $article): ?>
      <a class="carte" href="index.php?action=article&amp;id=<?= $article['id'] ?>">
        <span class="categorie"><?= htmlspecialchars($article['categorie']) ?></span>
        <h2><?= htmlspecialchars($article['titre']) ?></h2>
        <p><?= htmlspecialchars(mb_substr($article['contenu'], 0, 250)) ?>...</p>
      </a>
    <?php endforeach; ?>
  </main>

</body>
</html>
