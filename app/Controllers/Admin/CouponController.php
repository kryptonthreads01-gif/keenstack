<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class CouponController extends Controller
{
	public function index(): void
	{
		$coupons = $_SESSION['coupons'] ?? [ ['code'=>'WELCOME10','discount'=>10] ];
		$this->render('admin/coupons/index', ['coupons'=>$coupons, 'title'=>'Coupons'], 'layouts/admin');
	}

	public function store(): void
	{
		$code = strtoupper(trim((string)($_POST['code'] ?? '')));
		$discount = (float)($_POST['discount'] ?? 0);
		if ($code && $discount > 0) {
			$_SESSION['coupons'][] = ['code'=>$code,'discount'=>$discount];
		}
		header('Location: /admin/coupons');
	}
}

