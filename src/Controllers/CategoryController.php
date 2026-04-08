<?php

namespace App\Controllers;

use App\Services\CategoryService;
use App\Services\PostService;
use App\View;

class CategoryController
{
    private CategoryService $categoryService;
    private PostService $postService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
        $this->postService = new PostService();
    }

    public function show(string $id): void
    {
        $categoryId = (int) $id;
        $category = $this->categoryService->getById($categoryId);

        if (!$category) {
            http_response_code(404);
            echo '404 — Категория не найдена';
            return;
        }

        $sort = $_GET['sort'] ?? 'date';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->postService->getByCategory($categoryId, $sort, $page);

        View::render('category.tpl', [
            'category' => $category,
            'posts' => $result['posts'],
            'pagination' => [
                'current' => $result['page'],
                'total' => $result['total_pages'],
                'total_items' => $result['total'],
            ],
            'sort' => $sort,
        ]);
    }
}
