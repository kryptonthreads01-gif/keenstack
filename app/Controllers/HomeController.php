<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class HomeController extends Controller
{
	public function index(): void
	{
		$this->render('home/index', [
			'title' => 'Welcome to ShopLite',
			'featuredProducts' => [],
			'topProducts' => [],
		]);
	}
}

