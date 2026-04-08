<?php

namespace App\Repositories;

use App\Database;
use PDO;

class CategoryRepository
{
    public function findAll(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT * FROM categories ORDER BY name');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Категории, в которых есть хотя бы одна статья.
     */
    public function findWithPosts(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('
            SELECT DISTINCT c.*
            FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            ORDER BY c.name
        ');
        return $stmt->fetchAll();
    }

    public function create(string $name, string $description = ''): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        $stmt->execute(['name' => $name, 'description' => $description]);
        return (int) $db->lastInsertId();
    }
}
