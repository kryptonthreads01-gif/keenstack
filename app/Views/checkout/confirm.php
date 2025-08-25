<?php /** @var string $reference */ ?>
<section class="container py-5 text-center">
	<div class="display-6 mb-3">Order Confirmed</div>
	<p class="lead">Thank you! Your payment was successful.</p>
	<p>Reference: <strong><?= htmlspecialchars($reference) ?></strong></p>
	<a href="/orders/<?= htmlspecialchars($reference) ?>" class="btn btn-primary mt-3">View Order</a>
</section>

