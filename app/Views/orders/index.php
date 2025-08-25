<?php /** @var array $orders */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-4">Your Orders</h2>
	<?php if (empty($orders)): ?>
		<p>No orders yet.</p>
	<?php else: ?>
		<div class="table-responsive">
			<table class="table">
				<thead><tr><th>Reference</th><th>Status</th><th></th></tr></thead>
				<tbody>
					<?php foreach ($orders as $ref => $order): ?>
					<tr>
						<td><?= htmlspecialchars($ref) ?></td>
						<td><?= htmlspecialchars($order['status'] ?? 'paid') ?></td>
						<td class="text-end"><a href="/orders/<?= htmlspecialchars($ref) ?>" class="btn btn-sm btn-outline-primary">View</a></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</section>

