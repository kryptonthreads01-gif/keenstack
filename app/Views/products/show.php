<?php /** @var array $product */ ?>
<section class="container py-5">
	<div class="row g-4">
		<div class="col-md-6">
			<div class="ratio ratio-1x1 bg-light rounded"></div>
		</div>
		<div class="col-md-6">
			<h2 class="fw-bold text-capitalize"><?= htmlspecialchars(str_replace('-', ' ', $product['slug'])) ?></h2>
			<p class="text-muted">Great product with awesome features.</p>
			<div class="d-flex align-items-center gap-3 mb-3">
				<span class="fs-4 fw-bold">$99</span>
				<span class="badge bg-success">10% Off</span>
			</div>
			<form action="/cart/add" method="post" class="d-flex gap-2">
				<input type="hidden" name="slug" value="<?= htmlspecialchars($product['slug']) ?>">
				<input type="number" name="qty" value="1" min="1" class="form-control" style="width: 120px;">
				<button class="btn btn-primary">Add to Cart</button>
				<button formaction="/wishlist/add" class="btn btn-outline-secondary" type="submit">Add to Wishlist</button>
			</form>
		</div>
	</div>

	<hr class="my-5">
	<h4>Reviews</h4>
	<form action="/product/<?= htmlspecialchars($product['slug']) ?>/review" method="post" class="mb-4">
		<div class="row g-2">
			<div class="col-md-6"><input class="form-control" name="name" placeholder="Your name"></div>
			<div class="col-md-6">
				<select class="form-select" name="rating">
					<option value="5">★★★★★</option>
					<option value="4">★★★★☆</option>
					<option value="3">★★★☆☆</option>
					<option value="2">★★☆☆☆</option>
					<option value="1">★☆☆☆☆</option>
				</select>
			</div>
			<div class="col-12"><textarea class="form-control" name="comment" rows="3" placeholder="Write a review..."></textarea></div>
			<div class="col-12"><button class="btn btn-outline-primary">Submit Review</button></div>
		</div>
	</form>
	<div class="list-group">
		<div class="list-group-item">
			<div class="d-flex justify-content-between"><strong>Jane</strong><span>★★★★★</span></div>
			<p class="mb-0 text-muted">Loved it!</p>
		</div>
	</div>
</section>

