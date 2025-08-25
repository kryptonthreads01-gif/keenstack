<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class ProductController extends Controller
{
	public function index(): void
	{
		$this->render('products/index', [
			'title' => 'Products',
			'filters' => [],
			'products' => [],
		]);
	}

	public function show(array $params): void
	{
		$slug = $params['slug'] ?? '';
		$this->render('products/show', [
			'title' => 'Product ' . $slug,
			'product' => [ 'slug' => $slug ],
		]);
	}
}

