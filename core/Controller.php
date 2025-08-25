<?php
declare(strict_types=1);

namespace Core;

abstract class Controller
{
	/** @var array<string,mixed> */
	protected array $config;

	public function __construct(array $config)
	{
		$this->config = $config;
	}

	protected function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
	{
		View::render($view, $data, $layout);
	}
}

