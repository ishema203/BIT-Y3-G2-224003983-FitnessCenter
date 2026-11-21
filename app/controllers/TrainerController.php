<?php
class TrainerController
{
    static function index()
    {
        require_login();
        view('trainers/index', ['trainers' => Trainer::all()]);
    }
    static function form()
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $t = $id ? Trainer::find($id) : null;
        if ($id && !$t) not_found();
        view('trainers/form', ['t' => $t ?? [], 'errors' => []]);
    }
    static function save()
    {
        require_login();
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'specialization' => trim($_POST['specialization'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? '')
        ];
        $err = [];
        if (mb_strlen($d['full_name']) < 2 || mb_strlen($d['full_name']) > 100) $err[] = 'Full name must be 2-100 characters.';
        if ($d['specialization'] === '' || mb_strlen($d['specialization']) > 100) $err[] = 'Specialization is required (max 100 characters).';
        if (!preg_match('/^[0-9+\s\-]{7,20}$/', $d['phone'])) $err[] = 'Phone must be 7-20 digits (+, space, - allowed).';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Enter a valid email address.';
        elseif (Trainer::emailTaken($d['email'], $id)) $err[] = 'Another trainer already uses this email.';
        if ($err) {
            view('trainers/form', ['t' => $d + ['trainer_id' => $id], 'errors' => $err]);
            return;
        }
        if ($id) {
            Trainer::updateRow($id, $d);
            flash('Trainer updated.');
        } else {
            Trainer::insert($d);
            flash('Trainer added.');
        }
        redirect('trainers');
    }
    static function delete()
    {
        require_admin();
        csrf_check();
        Trainer::delete((int)($_POST['id'] ?? 0));
        flash('Trainer deleted.');
        redirect('trainers');
    }
}