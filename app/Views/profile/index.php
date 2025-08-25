<?php /** @var array $user */ ?>
<section class="container py-5" style="max-width:600px;">
	<h2 class="fw-bold mb-4">Profile Settings</h2>
	<form action="/profile" method="post" class="row g-3">
		<div class="col-12">
			<label class="form-label">Email</label>
			<input class="form-control" name="email" type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
		</div>
		<div class="col-12">
			<button class="btn btn-primary">Save</button>
		</div>
	</form>
</section>

