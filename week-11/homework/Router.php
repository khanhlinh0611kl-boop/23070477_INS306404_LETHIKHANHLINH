<?php

namespace App\Core;

use App\Controllers\ContactController;

class Router
{
    public function dispatch(string $uri, string $method): void
    {
        $method = strtoupper($method);

        // Support both ?route=/edit&id=1 and clean path /edit?id=1
        $route = $_GET['route'] ?? null;
        if ($route === null || $route === '') {
            $path = parse_url($uri, PHP_URL_PATH) ?? '/';
            $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

            if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($path, $scriptDir)) {
                $path = substr($path, strlen($scriptDir));
            }
            $path = preg_replace('#^/index\.php#', '', $path);
            $route = '/' . ltrim($path, '/');
        } else {
            $route = '/' . ltrim($route, '/');
        }

        $controller = new ContactController();

        match (true) {
            $route === '/' && $method === 'GET'       => $controller->index(),
            $route === '/create' && $method === 'GET'  => $controller->create(),
            $route === '/store' && $method === 'POST'  => $controller->store(),
            $route === '/edit' && $method === 'GET'    => $controller->edit(),
            $route === '/update' && $method === 'POST' => $controller->update(),
            $route === '/delete' && $method === 'GET',
            $route === '/delete' && $method === 'POST' => $controller->delete(),
            default => $this->notFound(),
        };
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo '<h1>404 - Không tìm thấy trang</h1><p><a href="index.php">Quay lại danh sách</a></p>';
    }
}
