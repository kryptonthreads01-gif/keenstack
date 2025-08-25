<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class ReviewController extends Controller
{
	public function store(array $params): void
	{
		$slug = $params['slug'] ?? '';
		// Placeholder for storing review
		header('Location: /product/' . urlencode($slug));
	}
}

