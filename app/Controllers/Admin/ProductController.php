<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class ProductController extends Controller
{
	public function index(): void
	{
		$this->render('admin/products/index', [ 'title' => 'Products' ], 'layouts/admin');
	}

	public function create(): void
	{
		$this->render('admin/products/create', [ 'title' => 'Create Product' ], 'layouts/admin');
	}

	public function store(): void
	{
		// Placeholder store logic
		header('Location: /admin/products');
	}

	public function edit(array $params): void
	{
		$this->render('admin/products/edit', [ 'id' => $params['id'] ?? '', 'title' => 'Edit Product' ], 'layouts/admin');
	}

	public function update(array $params): void
	{
		header('Location: /admin/products');
	}

	public function destroy(array $params): void
	{
		header('Location: /admin/products');
	}
}

