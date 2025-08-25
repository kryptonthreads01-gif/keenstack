<?php
declare(strict_types=1);

return [
	'app' => [
		'name' => 'ShopLite',
		'url' => getenv('APP_URL') ?: 'http://localhost:8000',
		'env' => getenv('APP_ENV') ?: 'local',
		'key' => getenv('APP_KEY') ?: 'changeme-key',
	],
	'db' => [
		'driver' => 'mysql',
		'host' => getenv('DB_HOST') ?: '127.0.0.1',
		'port' => (int)(getenv('DB_PORT') ?: '3306'),
		'database' => getenv('DB_NAME') ?: 'shoplite',
		'username' => getenv('DB_USER') ?: 'root',
		'password' => getenv('DB_PASS') ?: '',
		'charset' => 'utf8mb4',
		'collation' => 'utf8mb4_unicode_ci',
	],
	'paystack' => [
		'public_key' => getenv('PAYSTACK_PUBLIC_KEY') ?: '',
		'secret_key' => getenv('PAYSTACK_SECRET_KEY') ?: '',
		'callback_url' => getenv('PAYSTACK_CALLBACK_URL') ?: '/checkout/callback',
	],
];

