<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Router;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;

$router = new Router();

$router->add('', fn() => (new HomeController())->index());
$router->add('category/(\d+)', fn(string $id) => (new CategoryController())->show($id));
$router->add('post/(\d+)', fn(string $id) => (new PostController())->show($id));

$route = $_GET['route'] ?? '';
$router->dispatch($route);
