<?php
class AttendanceController
{
    static function index()
    {
        require_login();
        $date = trim($_GET['date'] ?? '');
        if ($date !== '' && !valid_date($date)) $date = '';
        view('attendance/index', ['rows' => Attendance::allWithMember($date), 'date' => $date]);
    }
    static function form()
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $a = $id ? Attendance::find($id) : null;
        if ($id && !$a) not_found();
        view('attendance/form', ['a' => $a ?? [], 'errors' => [], 'members' => Member::all()]);
    }
    static function save()
    {
        require_login();
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $out = trim($_POST['check_out_time'] ?? '');
        $d = [
            'member_id' => (int)($_POST['member_id'] ?? 0),
            'attendance_date' => trim($_POST['attendance_date'] ?? ''),
            'check_in_time' => trim($_POST['check_in_time'] ?? ''),
            'check_out_time' => $out === '' ? null : $out
        ];
        $err = [];
        $timeOk = fn($t) => (bool)preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', (string)$t);
        if (!Member::find($d['member_id'])) $err[] = 'Choose an existing member.';
        if (!valid_date($d['attendance_date'])) $err[] = 'Attendance date must be a valid date.';
        elseif ($d['attendance_date'] > date('Y-m-d')) $err[] = 'Attendance date cannot be in the future.';
        if (!$timeOk($d['check_in_time'])) $err[] = 'Check-in time must be a valid time (HH:MM).';
        if ($d['check_out_time'] !== null) {
            if (!$timeOk($d['check_out_time'])) $err[] = 'Check-out time must be a valid time (HH:MM).';
            elseif ($timeOk($d['check_in_time']) && substr($d['check_out_time'], 0, 5) <= substr($d['check_in_time'], 0, 5))
                $err[] = 'Check-out time must be after the check-in time.';
        }
        if (!$err && Attendance::exists($d['member_id'], $d['attendance_date'], $id))
            $err[] = 'This member already has an attendance record for that date.';
        if ($err) {
            view('attendance/form', ['a' => $d + ['attendance_id' => $id], 'errors' => $err, 'members' => Member::all()]);
            return;
        }
        if ($id) {
            Attendance::updateRow($id, $d);
            flash('Attendance updated.');
        } else {
            Attendance::insert($d);
            flash('Attendance recorded.');
        }
        redirect('attendance');
    }
    static function delete()
    {
        require_admin();
        csrf_check();
        Attendance::delete((int)($_POST['id'] ?? 0));
        flash('Attendance record deleted.');
        redirect('attendance');
    }
}
