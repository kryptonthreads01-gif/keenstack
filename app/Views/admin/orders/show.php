<?php /** @var array $order */ ?>
<h3 class="fw-bold mb-3">Order #<?= htmlspecialchars($order['reference']) ?></h3>
<p>Status: <span class="badge bg-info text-uppercase"><?= htmlspecialchars($order['status'] ?? 'paid') ?></span></p>

<form action="/admin/orders/<?= htmlspecialchars($order['reference']) ?>/status" method="post" class="row g-2 align-items-end" style="max-width:420px;">
	<div class="col-8">
		<label class="form-label">Update Status</label>
		<select name="status" class="form-select">
			<option value="processing">Processing</option>
			<option value="in_transit">In Transit</option>
			<option value="delivered">Delivered</option>
			<option value="cancelled">Cancelled</option>
		</select>
	</div>
	<div class="col-4">
		<button class="btn btn-primary w-100">Update</button>
	</div>
</form>

