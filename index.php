<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Router;
use App\Core\Request;

$request = Request::createFromGlobals();
$router = new Router();

$router->add('GET', '/', function () {
    return json_encode([
        'message' => 'Library API is working',
        'endpoints' => [
            '/auth/register' => 'POST',
            '/auth/login'    => 'POST',
            '/auth/me'       => 'GET (requires token)',
            '/users'         => 'GET',
            '/users/{id}/grant' => 'POST',
            '/users/{id}/books' => 'GET',
            '/books'         => 'GET, POST',
            '/books/{id}'    => 'GET, PUT, DELETE',
            '/books/{id}/restore' => 'POST',
            '/search/books'  => 'GET',
            '/books/from-search' => 'POST'
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
});

$router->add('POST', '/auth/register', [App\Controller\AuthController::class, 'register']);
$router->add('POST', '/auth/login', [App\Controller\AuthController::class, 'login']);
$router->add('GET', '/auth/me', [App\Controller\AuthController::class, 'me']);

$router->add('GET', '/users', [App\Controller\UserController::class, 'list']);
$router->add('POST', '/users/{id}/grant', [App\Controller\UserController::class, 'grantAccess']);
$router->add('GET', '/users/{id}/books', [App\Controller\UserController::class, 'userBooks']);

$router->add('GET', '/books', [App\Controller\BookController::class, 'list']);
$router->add('POST', '/books', [App\Controller\BookController::class, 'create']);
$router->add('GET', '/books/{id}', [App\Controller\BookController::class, 'show']);
$router->add('PUT', '/books/{id}', [App\Controller\BookController::class, 'update']);
$router->add('DELETE', '/books/{id}', [App\Controller\BookController::class, 'delete']);
$router->add('POST', '/books/{id}/restore', [App\Controller\BookController::class, 'restore']);

$router->add('GET', '/search/books', [App\Controller\SearchController::class, 'search']);
$router->add('POST', '/books/from-search', [App\Controller\SearchController::class, 'saveFromSearch']);

try {
    $response = $router->dispatch($request);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

if ($response !== null) {
    echo $response;
}