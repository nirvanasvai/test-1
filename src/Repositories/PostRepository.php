<?php

namespace App\Repositories;

use App\Database;
use PDO;

class PostRepository
{
    public function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM posts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findCategoriesByPostId(int $postId): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT c.* FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            WHERE pc.post_id = :post_id
        ');
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function findByCategory(int $categoryId, string $orderBy, int $limit, int $offset): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
            ORDER BY {$orderBy}
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue('category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countByCategory(int $categoryId): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT COUNT(*) FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
        ');
        $stmt->execute(['category_id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    public function findLatestByCategory(int $categoryId, int $limit): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ');
        $stmt->bindValue('category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findRelated(int $postId, int $limit): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT DISTINCT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id IN (
                SELECT category_id FROM post_categories WHERE post_id = :post_id
            )
            AND p.id != :post_id2
            ORDER BY p.created_at DESC
            LIMIT :limit
        ');
        $stmt->bindValue('post_id', $postId, PDO::PARAM_INT);
        $stmt->bindValue('post_id2', $postId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function incrementViews(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE posts SET views = views + 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function create(string $title, string $description, string $body, string $image = ''): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            INSERT INTO posts (title, description, body, image)
            VALUES (:title, :description, :body, :image)
        ');
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'body' => $body,
            'image' => $image,
        ]);
        return (int) $db->lastInsertId();
    }

    public function attachCategory(int $postId, int $categoryId): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)');
        $stmt->execute(['post_id' => $postId, 'category_id' => $categoryId]);
    }
}
