<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container my-3">
<h1>Delete user</h1>
<p>Delete <?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?>?</p>
<?php if ((int)$user->id === (int)auth()->id): ?>
<div class="alert alert-warning">You cannot delete your own account.</div>
<?php else: ?>
<form action="/users/delete?id=<?= (int)$user->id ?>" method="POST">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['users_csrf'], ENT_QUOTES, 'UTF-8') ?>">
<button type="submit" class="btn btn-danger">Confirm deletion</button>
</form>
<?php endif; ?>
<a class="btn btn-secondary mt-2" href="/users">Cancel</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
