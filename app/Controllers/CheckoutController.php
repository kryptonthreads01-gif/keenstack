<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Services\PaystackService;

final class CheckoutController extends Controller
{
	public function index(): void
	{
		$cart = $_SESSION['cart'] ?? [];
		if (empty($cart)) { header('Location: /cart'); return; }
		$this->render('checkout/index', [
			'cart' => $cart,
			'publicKey' => $this->config['paystack']['public_key'] ?? '',
		]);
	}

	public function initialize(): void
	{
		// This would normally create an order and initialize Paystack transaction server-side
		$amountKobo = (int)($_POST['amount_kobo'] ?? 0);
		$email = $_POST['email'] ?? '';
		if ($amountKobo < 100 || !$email) {
			http_response_code(422);
			echo json_encode(['error' => 'Invalid amount or email']);
			return;
		}
		$reference = 'REF_' . bin2hex(random_bytes(6));
		$_SESSION['pending_reference'] = $reference;
		echo json_encode([
			'reference' => $reference,
			'callback_url' => $this->config['paystack']['callback_url'] ?? '/checkout/callback',
		]);
	}

	public function callback(): void
	{
		$reference = $_GET['reference'] ?? ($_SESSION['pending_reference'] ?? '');
		$verification = PaystackService::verify($this->config, (string)$reference);
		if (!$verification || !($verification['status'] ?? false)) {
			http_response_code(400);
			echo 'Payment verification failed';
			return;
		}
		// Create order in session (placeholder persistence)
		$order = [
			'reference' => $reference,
			'amount' => $verification['data']['amount'] ?? 0,
			'status' => $verification['data']['status'] ?? 'success',
			'items' => $_SESSION['cart'] ?? [],
		];
		if (!isset($_SESSION['orders'])) { $_SESSION['orders'] = []; }
		$_SESSION['orders'][$reference] = $order;
		// Clear cart
		unset($_SESSION['cart']);
		$this->render('checkout/confirm', ['reference' => $reference]);
	}
}

