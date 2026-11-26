<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container my-3">
<h1>Users</h1>
<a class="btn btn-primary mb-3" href="/register">Register user</a>
<table class="table table-striped table-hover">
<thead><tr><th>ID</th><th>Email</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($users as $user): ?>
<tr><td><?= (int)$user->id ?></td><td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
<td><div class="btn-group">
<a class="btn btn-info" href="/users/view?id=<?= (int)$user->id ?>">View</a>
<a class="btn btn-warning" href="/users/edit?id=<?= (int)$user->id ?>">Edit</a>
<a class="btn btn-danger" href="/users/delete?id=<?= (int)$user->id ?>">Delete</a>
</div></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php if (!$users): ?><p>No users found.</p><?php endif; ?>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
