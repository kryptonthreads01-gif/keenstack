<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class BlogController extends Controller
{
	public function index(): void
	{
		$posts = [
			['slug'=>'welcome-to-shoplite','title'=>'Welcome to ShopLite','excerpt'=>'A modern PHP e-commerce scaffold.'],
		];
		$this->render('blog/index', ['posts' => $posts, 'title' => 'Blog']);
	}

	public function show(array $params): void
	{
		$slug = $params['slug'] ?? '';
		$post = ['slug'=>$slug, 'title'=>ucwords(str_replace('-', ' ', $slug)), 'content'=>'Lorem ipsum content'];
		$this->render('blog/show', ['post'=>$post, 'title'=>$post['title']]);
	}

	public function comment(array $params): void
	{
		$slug = $params['slug'] ?? '';
		// Placeholder store
		header('Location: /blog/' . urlencode($slug));
	}
}

