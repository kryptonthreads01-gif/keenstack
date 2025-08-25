<?php /** @var array $metrics */ ?>
<div class="container-fluid">
	<h2 class="fw-bold mb-4">Dashboard</h2>
	<div class="row g-3">
		<div class="col-sm-6 col-lg-3">
			<div class="p-3 bg-white rounded shadow-sm">
				<div class="text-muted">Orders</div>
				<div class="display-6 fw-bold"><?= (int)$metrics['orders'] ?></div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="p-3 bg-white rounded shadow-sm">
				<div class="text-muted">Earnings</div>
				<div class="display-6 fw-bold">$<?= number_format($metrics['earnings'],2) ?></div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="p-3 bg-white rounded shadow-sm">
				<div class="text-muted">Products</div>
				<div class="display-6 fw-bold"><?= (int)$metrics['products'] ?></div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="p-3 bg-white rounded shadow-sm">
				<div class="text-muted">Users</div>
				<div class="display-6 fw-bold"><?= (int)$metrics['users'] ?></div>
			</div>
		</div>
	</div>
</div>

