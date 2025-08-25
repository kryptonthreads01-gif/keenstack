<?php /** @var array $stats */ ?>
<h3 class="fw-bold mb-4">Earnings Overview</h3>
<div class="row g-3">
	<div class="col-md-4">
		<div class="p-3 bg-white rounded shadow-sm">
			<div class="text-muted">Today</div>
			<div class="h3">$<?= number_format($stats['today'],2) ?></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="p-3 bg-white rounded shadow-sm">
			<div class="text-muted">This Week</div>
			<div class="h3">$<?= number_format($stats['week'],2) ?></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="p-3 bg-white rounded shadow-sm">
			<div class="text-muted">This Month</div>
			<div class="h3">$<?= number_format($stats['month'],2) ?></div>
		</div>
	</div>
</div>

