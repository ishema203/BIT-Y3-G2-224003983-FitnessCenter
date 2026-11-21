<?php
class SubscriptionController
{
    const PLANS = ['Monthly', 'Quarterly', 'Annual', 'Student'];
    const STATUSES = ['active', 'expired', 'cancelled'];
    static function index()
    {
        require_login();
        view('subscriptions/index', ['subs' => Subscription::allWithMember()]);
    }
    static function form()
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $s = $id ? Subscription::find($id) : null;
        if ($id && !$s) not_found();
        view('subscriptions/form', ['s' => $s ?? [], 'errors' => [], 'members' => Member::all()]);
    }
    static function save()
    {
        require_login();
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'member_id' => (int)($_POST['member_id'] ?? 0),
            'plan_name' => $_POST['plan_name'] ?? '',
            'start_date' => trim($_POST['start_date'] ?? ''),
            'end_date' => trim($_POST['end_date'] ?? ''),
            'amount' => $_POST['amount'] ?? '',
            'status' => $_POST['status'] ?? ''
        ];
        $err = [];
        if (!Member::find($d['member_id'])) $err[] = 'Choose an existing member.';
        if (!in_array($d['plan_name'], self::PLANS, true)) $err[] = 'Choose a valid plan.';
        if (!valid_date($d['start_date']) || !valid_date($d['end_date'])) $err[] = 'Start and end dates must be valid dates.';
        elseif ($d['end_date'] < $d['start_date']) $err[] = 'End date cannot be before the start date.';
        if (!is_numeric($d['amount']) || (float)$d['amount'] < 0 || (float)$d['amount'] > 99999999) $err[] = 'Amount must be a number of 0 or more.';
        if (!in_array($d['status'], self::STATUSES, true)) $err[] = 'Choose a valid status.';
        if ($err) {
            view('subscriptions/form', ['s' => $d + ['subscription_id' => $id], 'errors' => $err, 'members' => Member::all()]);
            return;
        }
        $d['amount'] = round((float)$d['amount'], 2);
        if ($id) {
            Subscription::updateRow($id, $d);
            flash('Subscription updated.');
        } else {
            Subscription::insert($d);
            flash('Subscription added.');
        }
        redirect('subscriptions');
    }
    static function delete()
    {
        require_admin();
        csrf_check();
        Subscription::delete((int)($_POST['id'] ?? 0));
        flash('Subscription deleted.');
        redirect('subscriptions');
    }
}
