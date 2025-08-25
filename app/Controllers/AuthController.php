<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class AuthController extends Controller
{
	public function login(): void
	{
		$this->render('auth/login', ['title' => 'Login']);
	}

	public function doLogin(): void
	{
		$email = $_POST['email'] ?? '';
		$password = $_POST['password'] ?? '';
		if ($email && $password) {
			$_SESSION['user'] = ['email' => $email, 'is_admin' => true];
			header('Location: /admin');
			return;
		}
		header('Location: /login');
	}

	public function logout(): void
	{
		unset($_SESSION['user']);
		header('Location: /');
	}
}

