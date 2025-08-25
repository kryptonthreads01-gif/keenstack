<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;

final class OrderController extends Controller
{
	public function index(): void
	{
		$orders = $_SESSION['orders'] ?? [];
		$this->render('orders/index', ['orders' => $orders, 'title' => 'Your Orders']);
	}

	public function show(array $params): void
	{
		$reference = $params['reference'] ?? '';
		$order = ($_SESSION['orders'] ?? [])[$reference] ?? ['reference'=>$reference,'status'=>'paid'];
		$this->render('orders/show', ['order'=>$order, 'title'=>'Order ' . $reference]);
	}

	public function track(array $params): void
	{
		$reference = $params['reference'] ?? '';
		$status = 'in_transit';
		$this->render('orders/track', ['reference'=>$reference, 'status'=>$status, 'title'=>'Track ' . $reference]);
	}
}

