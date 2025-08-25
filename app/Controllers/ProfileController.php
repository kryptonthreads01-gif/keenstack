<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class ProfileController extends Controller
{
	public function index(): void
	{
		$user = $_SESSION['user'] ?? ['email' => 'guest@example.com'];
		$this->render('profile/index', ['user'=>$user, 'title'=>'Profile Settings']);
	}

	public function update(): void
	{
		$_SESSION['user']['email'] = $_POST['email'] ?? ($_SESSION['user']['email'] ?? '');
		header('Location: /profile');
	}
}

