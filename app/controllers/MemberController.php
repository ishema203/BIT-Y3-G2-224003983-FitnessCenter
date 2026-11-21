<?php
class MemberController
{
    static function index()
    {
        require_login();
        $q = trim($_GET['q'] ?? '');
        view('members/index', ['members' => $q === '' ? Member::all() : Member::search($q), 'q' => $q]);
    }
    static function form()
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $m = $id ? Member::find($id) : null;
        if ($id && !$m) not_found();
        view('members/form', ['m' => $m ?? [], 'errors' => []]);
    }
    static function save()
    {
        require_login();
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'join_date' => trim($_POST['join_date'] ?? '')
        ];
        $err = [];
        if (mb_strlen($d['full_name']) < 2 || mb_strlen($d['full_name']) > 100) $err[] = 'Full name must be 2-100 characters.';
        if (!preg_match('/^[0-9+\s\-]{7,20}$/', $d['phone'])) $err[] = 'Phone must be 7-20 digits (+, space, - allowed).';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Enter a valid email address.';
        elseif (Member::emailTaken($d['email'], $id)) $err[] = 'Another member already uses this email.';
        if (!valid_date($d['join_date'])) $err[] = 'Join date is not a valid date.';
        if ($err) {
            view('members/form', ['m' => $d + ['member_id' => $id], 'errors' => $err]);
            return;
        }
        if ($id) {
            Member::updateRow($id, $d);
            flash('Member updated.');
        } else {
            Member::insert($d);
            flash('Member added.');
        }
        redirect('members');
    }
    static function delete()
    {
        require_admin();
        csrf_check();
        Member::delete((int)($_POST['id'] ?? 0));
        flash('Member deleted (their subscriptions were removed too).');
        redirect('members');
    }
}
