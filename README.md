# LearnPHP — Users CRUD

Based on Kasparsu/ta23blearnphp. Uses the existing PHP router, controllers, models, SQLite and Bootstrap views.

## Run
Requires PHP 8.2+, PDO SQLite and Composer.
From the repository root:
```sh
composer install
php -S localhost:8000 -t public public/index.php
```
Register an account, log in, then open /users.

## User management
- List users: /users
- View: /users/view?id=ID
- Edit email: /users/edit?id=ID (GET and POST)
- Delete confirmation: /users/delete?id=ID (GET; POST performs deletion)
- Creation uses the existing registration route.
- Password hashes are never displayed. Edit/delete require a session and CSRF token. Self-deletion is blocked.
- This is a classroom demo: any authenticated user can manage other users, matching the existing posts controller pattern. A production deployment would need administrator authorization.

## Manual verification
Register two test accounts. Log in, open Users, view the second account, edit its email, then delete it using the confirmation form. Verify it disappears from the list. Try an invalid email, duplicate email and self-deletion. Log out and verify /users redirects to login.
