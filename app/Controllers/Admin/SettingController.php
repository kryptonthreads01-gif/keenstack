<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class SettingController extends Controller
{
	public function index(): void
	{
		$settings = [
			'site_name' => $this->config['app']['name'] ?? 'ShopLite',
			'currency' => 'USD',
		];
		$this->render('admin/settings/index', ['settings'=>$settings, 'title'=>'Website Settings'], 'layouts/admin');
	}

	public function update(): void
	{
		header('Location: /admin/settings');
	}
}

