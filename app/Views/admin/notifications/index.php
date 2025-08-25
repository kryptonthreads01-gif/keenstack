<?php /** @var array $notifications */ ?>
<h3 class="fw-bold mb-3">Notifications</h3>
<ul class="list-group">
	<?php foreach ($notifications as $n): ?>
		<li class="list-group-item d-flex justify-content-between align-items-center">
			<span><?= htmlspecialchars($n['text']) ?></span>
			<span class="badge bg-primary text-uppercase"><?= htmlspecialchars($n['type']) ?></span>
		</li>
	<?php endforeach; ?>
</ul>

