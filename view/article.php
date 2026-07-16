<?php
#VUE - Détail d'un article

/** @var array{dateCreation:string,titre:string,categorieId:int|string,categorie:string,contenu:string} $article */
/** @var array<int,array{id:int|string,libelle:string}> $categories */
 
$date = date('d/m/Y \à H\hi', strtotime($article['dateCreation']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($article['titre']) ?> - Polytech Actu</title>
  <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Actualités Polytechniciennes</h1>
  </header>

  <nav>
    <a href="index.php">Accueil</a>
    <?php foreach ($categories as $cat): ?>
      <a href="index.php?action=liste&amp;categorie=<?= $cat['id'] ?>"
         class="<?= (int) $cat['id'] === (int) $article['categorieId'] ? 'actif' : '' ?>">
        <?= htmlspecialchars($cat['libelle']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <main>
    <a class="bouton-retour" href="index.php?action=liste&amp;categorie=<?= $article['categorieId'] ?>">&#8592; Retour</a>

    <article class="article-complet">
      <h2><?= htmlspecialchars($article['titre']) ?></h2>
      <div class="meta">
        <?= htmlspecialchars($article['categorie']) ?> &bull; Publié le <?= $date ?>
      </div>
      <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
    </article>
  </main>

</body>
</html>
