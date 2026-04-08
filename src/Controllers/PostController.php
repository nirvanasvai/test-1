<?php

namespace App\Controllers;

use App\Services\PostService;
use App\View;

class PostController
{
    private PostService $postService;

    public function __construct()
    {
        $this->postService = new PostService();
    }

    public function show(string $id): void
    {
        $postId = (int) $id;
        $post = $this->postService->getById($postId);

        if (!$post) {
            http_response_code(404);
            echo '404 — Статья не найдена';
            return;
        }

        $this->postService->incrementViews($postId);
        $post['views']++;

        $related = $this->postService->getRelated($postId, 3);

        View::render('post.tpl', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
