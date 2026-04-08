<?php

namespace App\Services;

use App\Repositories\PostRepository;

class PostService
{
    private PostRepository $postRepo;

    public function __construct()
    {
        $this->postRepo = new PostRepository();
    }

    /**
     * Получить пост со всеми категориями.
     */
    public function getById(int $id): ?array
    {
        $post = $this->postRepo->findById($id);

        if (!$post) {
            return null;
        }

        $post['categories'] = $this->postRepo->findCategoriesByPostId($id);
        return $post;
    }

    /**
     * Посты категории с пагинацией и сортировкой.
     */
    public function getByCategory(int $categoryId, string $sort = 'date', int $page = 1, int $perPage = 6): array
    {
        $orderBy = match ($sort) {
            'views' => 'p.views DESC',
            default => 'p.created_at DESC',
        };

        $total = $this->postRepo->countByCategory($categoryId);
        $offset = ($page - 1) * $perPage;
        $posts = $this->postRepo->findByCategory($categoryId, $orderBy, $perPage, $offset);

        return [
            'posts' => $posts,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }

    /**
     * Похожие статьи (из тех же категорий).
     */
    public function getRelated(int $postId, int $limit = 3): array
    {
        return $this->postRepo->findRelated($postId, $limit);
    }

    public function incrementViews(int $id): void
    {
        $this->postRepo->incrementViews($id);
    }

    public function create(string $title, string $description, string $body, array $categoryIds, string $image = ''): int
    {
        $postId = $this->postRepo->create($title, $description, $body, $image);

        foreach ($categoryIds as $catId) {
            $this->postRepo->attachCategory($postId, (int) $catId);
        }

        return $postId;
    }
}
