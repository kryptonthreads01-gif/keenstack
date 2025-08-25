<?php /** @var array $cart */ /** @var string $publicKey */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-4">Checkout</h2>
	<div class="row g-4">
		<div class="col-lg-7">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">Billing Details</h5>
					<form id="checkout-form" class="row g-3">
						<div class="col-md-6"><label class="form-label">First name</label><input name="first_name" class="form-control" required></div>
						<div class="col-md-6"><label class="form-label">Last name</label><input name="last_name" class="form-control" required></div>
						<div class="col-12"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
						<div class="col-12"><label class="form-label">Address</label><input name="address" class="form-control" required></div>
						<div class="col-md-6"><label class="form-label">City</label><input name="city" class="form-control" required></div>
						<div class="col-md-6"><label class="form-label">Country</label><input name="country" class="form-control" required></div>
						<button class="btn btn-primary w-100" id="pay-btn" type="button">Pay with Paystack</button>
					</form>
				</div>
			</div>
		</div>
		<div class="col-lg-5">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">Order Summary</h5>
					<ul class="list-group list-group-flush">
						<?php $grand=0; foreach($cart as $slug=>$qty){ $price=99; $total=$price*$qty; $grand+=$total; ?>
						<li class="list-group-item d-flex justify-content-between"><span><?= htmlspecialchars($slug) ?> × <?= (int)$qty ?></span><strong>$<?= number_format($total,2) ?></strong></li>
						<?php } ?>
						<li class="list-group-item d-flex justify-content-between"><span>Subtotal</span><strong>$<?= number_format($grand,2) ?></strong></li>
						<li class="list-group-item d-flex justify-content-between"><span>Shipping</span><strong>$0.00</strong></li>
						<li class="list-group-item d-flex justify-content-between"><span>Total</span><strong id="grand-total" data-kobo="<?= (int)round($grand*100*1500) ?>">$<?= number_format($grand,2) ?></strong></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>

<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
const payBtn = document.getElementById('pay-btn');
const grandTotalEl = document.getElementById('grand-total');
const amountKobo = parseInt(grandTotalEl.getAttribute('data-kobo'), 10) || 0; // Example conversion placeholder
payBtn.addEventListener('click', async () => {
	const form = document.getElementById('checkout-form');
	const formData = new FormData(form);
	const email = formData.get('email');
	try {
		const resp = await fetch('/checkout/initialize', { method: 'POST', headers: { 'Accept': 'application/json' }, body: new URLSearchParams({ amount_kobo: amountKobo, email }) });
		const data = await resp.json();
		if (data.error) { alert(data.error); return; }
		const handler = PaystackPop.setup({
			key: '<?= htmlspecialchars($publicKey) ?>',
			email: email,
			amount: amountKobo,
			ref: data.reference,
			onClose: function(){
				alert('Payment window closed');
			},
			callback: function(response){
				window.location.href = '/checkout/callback?reference=' + encodeURIComponent(response.reference);
			}
		});
		handler.openIframe();
	} catch (e) {
		alert('Could not initialize payment.');
	}
});
</script>

