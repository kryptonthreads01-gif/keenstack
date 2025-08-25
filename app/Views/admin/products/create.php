<h3 class="fw-bold mb-3">Create Product</h3>
<form action="/admin/products" method="post" class="row g-3">
	<div class="col-md-6">
		<label class="form-label">Name</label>
		<input class="form-control" name="name" required>
	</div>
	<div class="col-md-6">
		<label class="form-label">Price</label>
		<input class="form-control" name="price" type="number" step="0.01" required>
	</div>
	<div class="col-12">
		<label class="form-label">Description</label>
		<textarea class="form-control" name="description" rows="4"></textarea>
	</div>
	<div class="col-12">
		<button class="btn btn-primary">Save</button>
	</div>
</form>

