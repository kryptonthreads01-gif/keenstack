<?php /** @var string $id */ ?>
<h3 class="fw-bold mb-3">Edit Product #<?= htmlspecialchars($id) ?></h3>
<form action="/admin/products/<?= htmlspecialchars($id) ?>" method="post" class="row g-3">
	<div class="col-md-6">
		<label class="form-label">Name</label>
		<input class="form-control" name="name" value="Sample Product <?= htmlspecialchars($id) ?>" required>
	</div>
	<div class="col-md-6">
		<label class="form-label">Price</label>
		<input class="form-control" name="price" type="number" step="0.01" value="<?= 10*(int)$id ?>" required>
	</div>
	<div class="col-12">
		<label class="form-label">Description</label>
		<textarea class="form-control" name="description" rows="4">Nice product</textarea>
	</div>
	<div class="col-12">
		<button class="btn btn-primary">Update</button>
	</div>
</form>

