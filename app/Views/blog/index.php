<?php /** @var array $posts */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-4">Blog</h2>
	<div class="row g-4">
		<?php foreach ($posts as $post): ?>
		<div class="col-md-6 col-lg-4">
			<div class="card h-100">
				<div class="card-body">
					<h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
					<p class="card-text text-muted"><?= htmlspecialchars($post['excerpt']) ?></p>
					<a href="/blog/<?= htmlspecialchars($post['slug']) ?>" class="btn btn-outline-primary">Read more</a>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</section>

