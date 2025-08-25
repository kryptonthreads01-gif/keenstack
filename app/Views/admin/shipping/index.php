<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="fw-bold">Shipping</h3>
	<form action="/admin/shipping" method="post" class="row g-2 align-items-center">
		<div class="col"><input class="form-control" name="name" placeholder="Method name"></div>
		<div class="col"><input class="form-control" name="cost" placeholder="Cost" type="number" step="0.01"></div>
		<div class="col-auto"><button class="btn btn-primary">Add</button></div>
	</form>
</div>

<table class="table">
	<thead><tr><th>Name</th><th>Cost</th></tr></thead>
	<tbody>
		<tr><td>Standard</td><td>$0.00</td></tr>
		<tr><td>Express</td><td>$9.99</td></tr>
	</tbody>
</table>

