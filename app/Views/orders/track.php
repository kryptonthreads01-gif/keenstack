<?php /** @var string $reference */ /** @var string $status */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-3">Track Order #<?= htmlspecialchars($reference) ?></h2>
	<p>Current status: <strong class="text-uppercase"><?= htmlspecialchars($status) ?></strong></p>
	<div class="progress" style="height: 10px;">
		<div class="progress-bar" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
	</div>
</section>

