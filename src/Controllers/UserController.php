<?php
namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function __construct()
    {
        if (!auth()) {
            redirect('/login');
            exit;
        }
        $_SESSION['users_csrf'] ??= bin2hex(random_bytes(32));
    }

    private function selectedUser()
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $user = $id ? User::find($id) : false;
        if (!$user) {
            http_response_code(404);
            exit('User not found');
        }
        return $user;
    }

    private function checkToken()
    {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['users_csrf'], $_POST['csrf'])) {
            http_response_code(403);
            exit('Invalid request token');
        }
    }

    public function index()
    {
        $users = User::all();
        view('users/index', compact('users'));
    }

    public function view()
    {
        $user = $this->selectedUser();
        view('users/view', compact('user'));
    }

    public function edit()
    {
        $user = $this->selectedUser();
        view('users/edit', compact('user'));
    }

    public function update()
    {
        $this->checkToken();
        $user = $this->selectedUser();
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $existing = User::where('email', $email);
        $error = '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $error = 'Enter a valid email address.';
        } else {
            foreach ($existing as $other) {
                if ((int)$other->id !== (int)$user->id) {
                    $error = 'This email is already in use.';
                    break;
                }
            }
        }
        if ($error) {
            http_response_code(422);
            view('users/edit', compact('user', 'error', 'email'));
            return;
        }
        $user->email = $email;
        $user->save();
        redirect('/users/view?id=' . $user->id);
    }

    public function confirmDelete()
    {
        $user = $this->selectedUser();
        view('users/delete', compact('user'));
    }

    public function destroy()
    {
        $this->checkToken();
        $user = $this->selectedUser();
        if ((int)$user->id === (int)auth()->id) {
            http_response_code(403);
            exit('You cannot delete your own account.');
        }
        $user->delete();
        redirect('/users');
    }
}
