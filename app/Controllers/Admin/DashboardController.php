<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class DashboardController extends Controller
{
	public function index(): void
	{
		$this->render('admin/dashboard', [
			'title' => 'Admin Dashboard',
			'metrics' => [
				'orders' => 12,
				'earnings' => 3456.78,
				'products' => 24,
				'users' => 6,
			],
		], 'layouts/admin');
	}
}

