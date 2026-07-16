<?php
#Centralise l'accès aux données de la table Categorie (pattern DAO).
class Categorie
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    # Récupère toutes les catégories, triées par identifiant.

    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT id, libelle FROM Categorie ORDER BY id'
        )->fetchAll();
    }
}
