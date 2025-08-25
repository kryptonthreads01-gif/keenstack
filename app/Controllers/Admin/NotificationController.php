<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;

final class NotificationController extends Controller
{
	public function index(): void
	{
		$notifications = [
			['type'=>'order','text'=>'New order received #REF_1234'],
			['type'=>'review','text'=>'New product review on Product 2'],
		];
		$this->render('admin/notifications/index', ['notifications'=>$notifications, 'title'=>'Notifications'], 'layouts/admin');
	}
}

