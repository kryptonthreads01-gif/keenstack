<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class BrandController extends Controller
{
	public function index(): void
	{
		$this->render('admin/brands/index', ['title' => 'Brands'], 'layouts/admin');
	}

	public function store(): void
	{
		header('Location: /admin/brands');
	}
}

