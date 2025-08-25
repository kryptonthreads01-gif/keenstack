<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class EarningController extends Controller
{
	public function index(): void
	{
		$stats = [
			'today' => 234.56,
			'week' => 1456.78,
			'month' => 6789.01,
		];
		$this->render('admin/earnings/index', ['stats' => $stats, 'title' => 'Earnings Overview'], 'layouts/admin');
	}
}

