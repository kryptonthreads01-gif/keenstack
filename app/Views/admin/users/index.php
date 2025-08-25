<?php /** @var array $users */ ?>
<h3 class="fw-bold mb-3">Users</h3>
<table class="table align-middle">
	<thead><tr><th>ID</th><th>Email</th><th>Role</th><th></th></tr></thead>
	<tbody>
		<?php foreach ($users as $u): ?>
		<tr>
			<td><?= (int)$u['id'] ?></td>
			<td><?= htmlspecialchars($u['email']) ?></td>
			<td><?= htmlspecialchars($u['role']) ?></td>
			<td class="text-end">
				<form action="/admin/users/<?= (int)$u['id'] ?>/role" method="post" class="d-inline-flex gap-2">
					<select name="role" class="form-select form-select-sm" style="width:auto;">
						<option <?= $u['role']==='customer'?'selected':'' ?> value="customer">Customer</option>
						<option <?= $u['role']==='admin'?'selected':'' ?> value="admin">Admin</option>
					</select>
					<button class="btn btn-sm btn-outline-primary">Update</button>
				</form>
			</td>
		</tr>
		<?php endforeach; ?>
	</tbody>
</table>

