<?php /** @var array $coupons */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="fw-bold">Coupons</h3>
	<form action="/admin/coupons" method="post" class="row g-2 align-items-center">
		<div class="col"><input class="form-control" name="code" placeholder="Code (e.g. WELCOME10)"></div>
		<div class="col"><input class="form-control" name="discount" placeholder="Discount %" type="number" step="0.01"></div>
		<div class="col-auto"><button class="btn btn-primary">Add</button></div>
	</form>
</div>

<table class="table">
	<thead><tr><th>Code</th><th>Discount</th></tr></thead>
	<tbody>
		<?php foreach ($coupons as $c): ?>
			<tr><td><?= htmlspecialchars($c['code']) ?></td><td><?= htmlspecialchars((string)$c['discount']) ?>%</td></tr>
		<?php endforeach; ?>
	</tbody>
</table>

