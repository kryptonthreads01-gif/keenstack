<?php
declare(strict_types=1);

namespace Core;

final class View
{
	public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
	{
		extract($data, EXTR_OVERWRITE);
		$viewFile = BASE_PATH . '/app/Views/' . ltrim($view, '/') . '.php';
		if (!is_file($viewFile)) {
			http_response_code(500);
			echo 'View not found: ' . htmlspecialchars($view);
			return;
		}
		ob_start();
		require $viewFile;
		$content = ob_get_clean();
		if ($layout === null) {
			echo $content;
			return;
		}
		$layoutFile = BASE_PATH . '/app/Views/' . ltrim($layout, '/') . '.php';
		if (is_file($layoutFile)) {
			require $layoutFile;
			return;
		}
		echo $content;
	}
}

