<section class="container py-5">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h2 class="fw-bold">All Products</h2>
		<form class="d-flex gap-2" method="get">
			<input type="text" name="q" class="form-control" placeholder="Search products...">
			<select name="category" class="form-select">
				<option value="">All Categories</option>
			</select>
			<select name="sort" class="form-select">
				<option value="latest">Latest</option>
				<option value="top">Top Rated</option>
				<option value="price_asc">Price: Low to High</option>
				<option value="price_desc">Price: High to Low</option>
			</select>
			<button class="btn btn-primary">Filter</button>
		</form>
	</div>

	<div class="row g-4">
		<?php for ($i = 0; $i < 8; $i++): ?>
			<div class="col-6 col-md-4 col-lg-3">
				<div class="card product-card h-100">
					<div class="ratio ratio-1x1 bg-light rounded-top"></div>
					<div class="card-body">
						<h6 class="card-title">Product <?= $i + 1 ?></h6>
						<div class="d-flex justify-content-between align-items-center">
							<span class="fw-bold">$<?= 10 * ($i + 1) ?></span>
							<a href="/product/sample-product-<?= $i + 1 ?>" class="btn btn-sm btn-outline-primary">View</a>
						</div>
					</div>
				</div>
			</div>
		<?php endfor; ?>
	</div>
</section>

