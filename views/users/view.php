<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container my-3">
<h1>View user</h1>
<table class="table table-striped"><tbody>
<tr><th>ID</th><td><?= (int)$user->id ?></td></tr>
<tr><th>Email</th><td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td></tr>
</tbody></table>
<a class="btn btn-warning" href="/users/edit?id=<?= (int)$user->id ?>">Edit</a>
<a class="btn btn-secondary" href="/users">Back</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
