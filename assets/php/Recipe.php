<?php

require_once __DIR__ . '/../../php/Database.php';

class Recipe extends Database
{
    private string $path;

    public function __construct()
    {
        parent::__construct();

        // Dossier où les images seront enregistrées
        $this->path = $_SERVER['DOCUMENT_ROOT'] . '/assets/img/save';

        // Crée la table si elle n'existe pas
        $this->db->exec("CREATE TABLE IF NOT EXISTS recipe (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            thumbnail TEXT NOT NULL
        )");
    }

    // Retourne le chemin d'enregistrement des images
    public function getPath(): string
    {
        return $this->path;
    }

    // Enregistre l'image envoyée via le formulaire et retourne son nom
    public function saveImg(): string
    {
        if (!isset($_FILES['thumbnail']) || $_FILES['thumbnail']['error'] !== 0) {
            return 'default.jpg'; // Image par défaut si rien n'est uploadé
        }

        $time = time();
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $name = "$time.$ext";

        move_uploaded_file($_FILES['thumbnail']['tmp_name'], "{$this->path}/{$name}");

        return $name;
    }

    // Enregistre une recette en base de données
    public function save(string $title, string $description, string $thumbnail): int
    {
        $stmt = $this->db->prepare("INSERT INTO recipe (title, description, thumbnail) VALUES (:title, :description, :thumbnail)");
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':thumbnail', $thumbnail);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }


    // Récupère toutes les recettes
    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM recipe ORDER BY id DESC")->fetchAll();
    }

    // Récupère une recette par ID
    public function get(string $id): array|null
    {
        $stmt = $this->db->prepare("SELECT * FROM recipe WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Pagination : récupère un certain nombre de recettes à partir d’un décalage
    public function getAllLimited(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare("SELECT * FROM recipe ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
