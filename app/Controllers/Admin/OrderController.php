<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class OrderController extends Controller
{
	public function index(): void
	{
		$orders = $_SESSION['orders'] ?? [];
		$this->render('admin/orders/index', ['orders' => $orders, 'title' => 'Orders'], 'layouts/admin');
	}

	public function show(array $params): void
	{
		$ref = $params['reference'] ?? '';
		$order = ($_SESSION['orders'] ?? [])[$ref] ?? ['reference'=>$ref,'status'=>'paid'];
		$this->render('admin/orders/show', ['order' => $order, 'title' => 'Order '.$ref], 'layouts/admin');
	}

	public function updateStatus(array $params): void
	{
		$ref = $params['reference'] ?? '';
		$status = $_POST['status'] ?? 'processing';
		$_SESSION['orders'][$ref]['status'] = $status;
		header('Location: /admin/orders/' . urlencode($ref));
	}
}

