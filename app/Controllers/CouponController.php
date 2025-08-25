<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class CouponController extends Controller
{
	public function apply(): void
	{
		$code = strtoupper(trim((string)($_POST['code'] ?? '')));
		if (!$code) { header('Location: /cart'); return; }
		$_SESSION['coupon'] = $code;
		header('Location: /cart');
	}
}

