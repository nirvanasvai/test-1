<?php

namespace App\Controllers;

use App\Services\CategoryService;
use App\View;

class HomeController
{
    private CategoryService $categoryService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    public function index(): void
    {
        $categories = $this->categoryService->getCategoriesWithLatestPosts(3);
        View::render('home.tpl', ['categories' => $categories]);
    }
}
