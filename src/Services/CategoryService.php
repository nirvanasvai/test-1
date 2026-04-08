<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

class CategoryService
{
    private CategoryRepository $categoryRepo;
    private PostRepository $postRepo;

    public function __construct()
    {
        $this->categoryRepo = new CategoryRepository();
        $this->postRepo = new PostRepository();
    }

    public function getById(int $id): ?array
    {
        return $this->categoryRepo->findById($id);
    }

    /**
     * Категории с последними N постами (для главной).
     */
    public function getCategoriesWithLatestPosts(int $limit = 3): array
    {
        $categories = $this->categoryRepo->findWithPosts();

        foreach ($categories as &$category) {
            $category['posts'] = $this->postRepo->findLatestByCategory($category['id'], $limit);
        }

        return $categories;
    }

    public function create(string $name, string $description = ''): int
    {
        return $this->categoryRepo->create($name, $description);
    }
}
