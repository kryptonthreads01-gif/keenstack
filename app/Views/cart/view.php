<?php /** @var array $cart */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-4">Your Cart</h2>
	<?php if (empty($cart)): ?>
		<p>Your cart is empty.</p>
	<?php else: ?>
		<div class="table-responsive">
			<table class="table align-middle">
				<thead>
					<tr><th>Product</th><th style="width:160px">Quantity</th><th>Price</th><th>Total</th><th></th></tr>
				</thead>
				<tbody>
				<?php $grand = 0; foreach ($cart as $slug => $qty): $price = 99; $total = $qty * $price; $grand += $total; ?>
					<tr>
						<td><a href="/product/<?= htmlspecialchars($slug) ?>" class="text-decoration-none"><?= htmlspecialchars($slug) ?></a></td>
						<td>
							<form action="/cart/update" method="post" class="d-flex">
								<input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
								<input type="number" name="qty" min="0" value="<?= (int)$qty ?>" class="form-control">
								<button class="btn btn-sm btn-outline-primary ms-2">Update</button>
							</form>
						</td>
						<td>$<?= number_format($price, 2) ?></td>
						<td>$<?= number_format($total, 2) ?></td>
						<td>
							<form action="/cart/remove" method="post">
								<input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
								<button class="btn btn-sm btn-outline-danger">Remove</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="row g-3 justify-content-end">
			<div class="col-md-6 col-lg-4">
				<form class="input-group mb-3" action="/coupon/apply" method="post">
					<input type="text" class="form-control" name="code" placeholder="Coupon code">
					<button class="btn btn-outline-secondary">Apply</button>
				</form>
				<div class="bg-light p-3 rounded">
					<div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>$<?= number_format($grand, 2) ?></strong></div>
					<div class="d-flex justify-content-between mb-2"><span>Discount</span><strong>$0.00</strong></div>
					<div class="d-flex justify-content-between mb-3"><span>Shipping</span><strong>$0.00</strong></div>
					<div class="d-flex justify-content-between fs-5"><span>Total</span><strong>$<?= number_format($grand, 2) ?></strong></div>
					<a href="/checkout" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>

