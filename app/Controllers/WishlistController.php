<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class WishlistController extends Controller
{
	public function view(): void
	{
		$wishlist = $_SESSION['wishlist'] ?? [];
		$this->render('wishlist/view', ['wishlist' => $wishlist, 'title' => 'Wishlist']);
	}

	public function add(): void
	{
		$slug = $_POST['slug'] ?? '';
		if (!$slug) { header('Location: /wishlist'); return; }
		if (!isset($_SESSION['wishlist'])) { $_SESSION['wishlist'] = []; }
		$_SESSION['wishlist'][$slug] = true;
		header('Location: /wishlist');
	}

	public function remove(): void
	{
		$slug = $_POST['slug'] ?? '';
		if (isset($_SESSION['wishlist'][$slug])) { unset($_SESSION['wishlist'][$slug]); }
		header('Location: /wishlist');
	}
}

