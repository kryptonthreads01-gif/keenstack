<?php /** @var array $settings */ ?>
<h3 class="fw-bold mb-3">Website Settings</h3>
<form action="/admin/settings" method="post" class="row g-3" style="max-width:560px;">
	<div class="col-12">
		<label class="form-label">Site Name</label>
		<input class="form-control" name="site_name" value="<?= htmlspecialchars($settings['site_name']) ?>">
	</div>
	<div class="col-12">
		<label class="form-label">Currency</label>
		<input class="form-control" name="currency" value="<?= htmlspecialchars($settings['currency']) ?>">
	</div>
	<div class="col-12">
		<button class="btn btn-primary">Save Settings</button>
	</div>
</form>

