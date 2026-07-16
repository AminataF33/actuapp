<?php

class Article
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

 #Récupère tous les articles, du plus récent au plus ancien.

    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             ORDER BY a.dateCreation DESC'
        )->fetchAll();
    }

   #Récupère les articles d'une catégorie donnée.
 
    public function getByCategorie(int $catId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             WHERE a.categorie = :cat
             ORDER BY a.dateCreation DESC'
        );
        $requete->execute(['cat' => $catId]);
        return $requete->fetchAll();
    }

    # Récupère un article par son identifiant.
    # Retourne null si l'article n'existe pas.
    public function getById(int $id): ?array
    {
        $requete = $this->pdo->prepare(
            'SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                    c.id AS categorieId, c.libelle AS categorie
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             WHERE a.id = :id'
        );
        $requete->execute(['id' => $id]);
        $article = $requete->fetch();
        return $article ?: null;
    }
}
