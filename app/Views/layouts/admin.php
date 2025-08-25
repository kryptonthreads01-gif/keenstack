<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin - ShopLite</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="/assets/css/app.css" rel="stylesheet">
</head>
<body>
	<nav class="navbar navbar-dark bg-dark">
		<div class="container-fluid">
			<a class="navbar-brand" href="/admin">Admin</a>
			<div class="d-flex gap-2">
				<a href="/" class="btn btn-outline-light btn-sm">View Site</a>
				<a href="/logout" class="btn btn-outline-light btn-sm">Logout</a>
			</div>
		</div>
	</nav>
	<div class="container-fluid">
		<div class="row">
			<aside class="col-md-2 col-lg-2 col-xl-2 bg-light min-vh-100 p-0">
				<div class="list-group rounded-0">
					<a href="/admin" class="list-group-item list-group-item-action">Dashboard</a>
					<a href="/admin/products" class="list-group-item list-group-item-action">Products</a>
					<a href="/admin/categories" class="list-group-item list-group-item-action">Categories</a>
					<a href="/admin/orders" class="list-group-item list-group-item-action">Orders</a>
					<a href="/admin/coupons" class="list-group-item list-group-item-action">Coupons</a>
					<a href="/admin/media" class="list-group-item list-group-item-action">Media & Banners</a>
					<a href="/admin/reviews" class="list-group-item list-group-item-action">Reviews & Comments</a>
					<a href="/admin/users" class="list-group-item list-group-item-action">Users</a>
					<a href="/admin/settings" class="list-group-item list-group-item-action">Settings</a>
				</div>
			</aside>
			<main class="col-md-10 col-lg-10 col-xl-10 p-4">
				<?= $content ?>
			</main>
		</div>
	</div>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

