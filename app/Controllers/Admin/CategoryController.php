<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class CategoryController extends Controller
{
	public function index(): void
	{
		$this->render('admin/categories/index', ['title' => 'Categories'], 'layouts/admin');
	}

	public function store(): void
	{
		header('Location: /admin/categories');
	}
}

