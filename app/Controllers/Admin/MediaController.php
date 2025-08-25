<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class MediaController extends Controller
{
	public function index(): void
	{
		$this->render('admin/media/index', ['title' => 'Media Manager'], 'layouts/admin');
	}

	public function upload(): void
	{
		// Placeholder: not actually storing files here
		header('Location: /admin/media');
	}
}

