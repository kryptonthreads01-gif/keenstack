<?php /** @var array $orders */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="fw-bold">Orders</h3>
	<form class="d-flex gap-2">
		<input class="form-control" placeholder="Search reference...">
		<button class="btn btn-outline-primary" type="button">Search</button>
	</form>
</div>

<div class="table-responsive">
	<table class="table align-middle">
		<thead><tr><th>Reference</th><th>Status</th><th></th></tr></thead>
		<tbody>
			<?php foreach ($orders as $ref => $order): ?>
			<tr>
				<td><?= htmlspecialchars($ref) ?></td>
				<td><?= htmlspecialchars($order['status'] ?? 'paid') ?></td>
				<td class="text-end"><a href="/admin/orders/<?= htmlspecialchars($ref) ?>" class="btn btn-sm btn-outline-primary">View</a></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

