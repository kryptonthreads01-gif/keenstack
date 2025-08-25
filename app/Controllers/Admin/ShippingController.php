<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class ShippingController extends Controller
{
	public function index(): void
	{
		$this->render('admin/shipping/index', ['title' => 'Shipping Methods'], 'layouts/admin');
	}

	public function store(): void
	{
		header('Location: /admin/shipping');
	}
}

