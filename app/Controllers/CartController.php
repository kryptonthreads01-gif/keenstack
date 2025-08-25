<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class CartController extends Controller
{
	public function view(): void
	{
		$cart = $_SESSION['cart'] ?? [];
		$this->render('cart/view', ['cart' => $cart, 'title' => 'Your Cart']);
	}

	public function add(): void
	{
		$slug = $_POST['slug'] ?? '';
		$qty = max(1, (int)($_POST['qty'] ?? 1));
		if (!$slug) {
			header('Location: /cart');
			return;
		}
		if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
		$_SESSION['cart'][$slug] = ($_SESSION['cart'][$slug] ?? 0) + $qty;
		header('Location: /cart');
	}

	public function update(): void
	{
		$slug = $_POST['slug'] ?? '';
		$qty = max(0, (int)($_POST['qty'] ?? 1));
		if (!$slug) { header('Location: /cart'); return; }
		if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
		if ($qty === 0) { unset($_SESSION['cart'][$slug]); }
		else { $_SESSION['cart'][$slug] = $qty; }
		header('Location: /cart');
	}

	public function remove(): void
	{
		$slug = $_POST['slug'] ?? '';
		if (isset($_SESSION['cart'][$slug])) { unset($_SESSION['cart'][$slug]); }
		header('Location: /cart');
	}
}

