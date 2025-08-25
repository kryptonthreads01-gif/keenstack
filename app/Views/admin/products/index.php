<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="fw-bold">Products</h3>
	<a href="/admin/products/create" class="btn btn-primary">Create</a>
</div>

<div class="table-responsive">
	<table class="table align-middle">
		<thead>
			<tr><th>ID</th><th>Name</th><th>Price</th><th>Status</th><th></th></tr>
		</thead>
		<tbody>
			<?php for ($i=1; $i<=5; $i++): ?>
			<tr>
				<td><?= $i ?></td>
				<td>Sample Product <?= $i ?></td>
				<td>$<?= 10*$i ?></td>
				<td><span class="badge bg-success">Active</span></td>
				<td class="text-end">
					<a href="/admin/products/<?= $i ?>/edit" class="btn btn-sm btn-outline-primary">Edit</a>
					<form action="/admin/products/<?= $i ?>/delete" method="post" class="d-inline">
						<button class="btn btn-sm btn-outline-danger">Delete</button>
					</form>
				</td>
			</tr>
			<?php endfor; ?>
		</tbody>
	</table>
</div>

