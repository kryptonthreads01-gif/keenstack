<?php /** @var array $order */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-3">Order #<?= htmlspecialchars($order['reference']) ?></h2>
	<p>Status: <span class="badge bg-success text-uppercase"><?= htmlspecialchars($order['status']) ?></span></p>
	<a href="/track/<?= htmlspecialchars($order['reference']) ?>" class="btn btn-outline-primary">Track Shipment</a>
</section>

