<?php
declare(strict_types=1);

namespace Core;

final class Router
{
	/** @var array<string, array<int, array{pattern:string, handler:callable|string}>> */
	private array $routes = [];

	/** @var array<string,mixed> */
	private array $config;

	public function __construct(array $config)
	{
		$this->config = $config;
	}

	public function get(string $pattern, $handler): void
	{
		$this->add('GET', $pattern, $handler);
	}

	public function post(string $pattern, $handler): void
	{
		$this->add('POST', $pattern, $handler);
	}

	public function add(string $method, string $pattern, $handler): void
	{
		$this->routes[$method][] = [
			'pattern' => $this->normalizePattern($pattern),
			'handler' => $handler,
		];
	}

	public function dispatch(string $method, string $uri): void
	{
		$path = parse_url($uri, PHP_URL_PATH) ?: '/';
		$routes = $this->routes[$method] ?? [];
		foreach ($routes as $route) {
			$pattern = '#^' . $route['pattern'] . '$#';
			if (preg_match($pattern, $path, $matches)) {
				$params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
				$handler = $route['handler'];
				if (is_string($handler)) {
					[$controller, $action] = explode('@', $handler);
					$controllerClass = '\\App\\Controllers\\' . $controller;
					if (str_starts_with($controller, 'Admin\\')) {
						$controllerClass = '\\App\\Controllers\\' . $controller;
					}
					$instance = new $controllerClass($this->config);
					call_user_func([$instance, $action], $params);
					return;
				}
				if (is_callable($handler)) {
					call_user_func($handler, $params);
					return;
				}
			}
		}
		http_response_code(404);
		echo '404 Not Found';
	}

	private function normalizePattern(string $pattern): string
	{
		$pattern = rtrim($pattern, '/') ?: '/';
		$pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
		return $pattern ?? '/';
	}
}

