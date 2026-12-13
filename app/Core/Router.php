<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $action): void
    {
        $this->routes[$path]['GET'] = $action;
    }

    public function post(string $path, callable $action): void
    {
        $this->routes[$path]['POST'] = $action;
    }

    public function dispatch(string $method, string $path): void
    {
        if (!isset($this->routes[$path])) {
            http_response_code(404);
            exit(e('Halaman tidak ditemukan.'));
        }
        if (!isset($this->routes[$path][$method])) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_keys($this->routes[$path])));
            exit(e('Metode tidak diizinkan.'));
        }
        if ($method === 'POST' && (!is_string($_POST['token'] ?? null)
            || !hash_equals($_SESSION['token'], $_POST['token']))) {
            http_response_code(403);
            exit(e('Token tidak valid. Muat ulang halaman daftar siswa.'));
        }
        ($this->routes[$path][$method])();
    }
}
