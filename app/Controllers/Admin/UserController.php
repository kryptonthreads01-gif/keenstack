<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class UserController extends Controller
{
	public function index(): void
	{
		$users = [
			['id'=>1,'email'=>'admin@example.com','role'=>'admin'],
			['id'=>2,'email'=>'user@example.com','role'=>'customer'],
		];
		$this->render('admin/users/index', ['users'=>$users, 'title'=>'Users'], 'layouts/admin');
	}

	public function updateRole(array $params): void
	{
		// Placeholder
		header('Location: /admin/users');
	}
}

