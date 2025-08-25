<?php /** @var array $wishlist */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-4">Wishlist</h2>
	<?php if (empty($wishlist)): ?>
		<p>No items in wishlist.</p>
	<?php else: ?>
		<div class="row g-4">
			<?php foreach ($wishlist as $slug => $v): ?>
			<div class="col-6 col-md-4 col-lg-3">
				<div class="card h-100 product-card">
					<div class="ratio ratio-1x1 bg-light rounded-top"></div>
					<div class="card-body">
						<h6 class="card-title text-capitalize"><?= htmlspecialchars(str_replace('-', ' ', $slug)) ?></h6>
						<form action="/cart/add" method="post" class="d-flex gap-2">
							<input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
							<button class="btn btn-sm btn-outline-primary">Add to Cart</button>
						</form>
						<form action="/wishlist/remove" method="post" class="mt-2">
							<input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
							<button class="btn btn-sm btn-outline-danger">Remove</button>
						</form>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

