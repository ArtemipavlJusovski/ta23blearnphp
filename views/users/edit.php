<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container my-3">
<h1>Edit user</h1>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form action="/users/edit?id=<?= (int)$user->id ?>" method="POST">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['users_csrf'], ENT_QUOTES, 'UTF-8') ?>">
<div class="mb-3"><label for="email" class="form-label">Email</label>
<input id="email" name="email" type="email" maxlength="254" class="form-control" required value="<?= htmlspecialchars($email ?? $user->email, ENT_QUOTES, 'UTF-8') ?>"></div>
<button class="btn btn-primary" type="submit">Update</button>
<a class="btn btn-secondary" href="/users">Cancel</a>
</form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
