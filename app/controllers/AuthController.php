<?php
class AuthController
{
    static function loginForm()
    {
        view('auth/login', ['errors' => [], 'old' => []]);
    }
    static function login()
    {
        csrf_check();
        $name = trim($_POST['username'] ?? '');
        $u = User::findByUsername($name);
        if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $u['user_id'], 'username' => $u['username'], 'role' => $u['role']];
            redirect('dashboard');
        }
        view('auth/login', ['errors' => ['Invalid username or password.'], 'old' => ['username' => $name]]);
    }
    static function registerForm()
    {
        view('auth/register', ['errors' => [], 'old' => []]);
    }
    static function register()
    {
        csrf_check();
        $d = ['username' => trim($_POST['username'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
        $pw = $_POST['password'] ?? '';
        $err = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $d['username'])) $err[] = 'Username: 3-30 letters, numbers or underscores.';
        elseif (User::usernameTaken($d['username'])) $err[] = 'That username is already taken.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Enter a valid email address.';
        elseif (User::emailTaken($d['email'])) $err[] = 'That email is already registered.';
        if (strlen($pw) < 8) $err[] = 'Password must be at least 8 characters.';
        if ($pw !== ($_POST['password2'] ?? '')) $err[] = 'Passwords do not match.';
        if ($err) {
            view('auth/register', ['errors' => $err, 'old' => $d]);
            return;
        }
        User::insert($d + ['password_hash' => password_hash($pw, PASSWORD_DEFAULT), 'role' => 'staff']);
        flash('Account created. Please sign in.');
        redirect('auth/login');
    }
    static function logout()
    {
        csrf_check();
        $_SESSION = [];
        session_destroy();
        session_start();
        session_regenerate_id(true);
        flash('You have been signed out.');
        redirect('auth/login');
    }
}
