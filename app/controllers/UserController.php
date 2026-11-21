<?php
class UserController
{
    static function index()
    {
        require_admin();
        view('users/index', ['users' => User::all()]);
    }
    static function role()
    {
        require_admin();
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $role = $_POST['role'] ?? '';
        if (!in_array($role, ['admin', 'staff'], true) || !User::find($id)) {
            flash('Invalid request.');
            redirect('users');
        }
        if ($id === (int)current_user()['id']) {
            flash('You cannot change your own role.');
            redirect('users');
        }
        User::updateRow($id, ['role' => $role]);
        flash('Role updated.');
        redirect('users');
    }
    static function delete()
    {
        require_admin();
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)current_user()['id']) {
            flash('You cannot delete your own account.');
            redirect('users');
        }
        User::delete($id);
        flash('User deleted.');
        redirect('users');
    }
}
