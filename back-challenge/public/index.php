<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Http\Router;
use App\Repositories\ProductRepository;
use App\Services\ProductService;
use App\Controllers\ProductController;
use App\Http\Response;

try {
    $pdo = Database::getInstance()->getConnection();

    $productRepository = new ProductRepository($pdo);
    $productoService    = new ProductService($productRepository);
    $productoController  = new ProductController($productoService);

    $router = new Router();

    $router->get('/products', [$productoController, 'index']);
    $router->get('/products/{id}', [$productoController, 'show']);
    $router->post('/products', [$productoController, 'store']);
    $router->put('/products/{id}', [$productoController, 'update']);
    $router->delete('/products/{id}', [$productoController, 'destroy']);

    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

} catch (\Throwable $e) {
    Response::json(['error' => 'Internal Server Error', 'detail' => $e->getMessage()], 500);
}