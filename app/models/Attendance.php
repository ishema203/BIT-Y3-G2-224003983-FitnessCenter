<?php
class Attendance extends Model
{
    protected static string $table = 'attendance';
    protected static string $pk = 'attendance_id';

    public static function allWithMember(string $date = ''): array
    {
        $sql = 'SELECT a.*, m.full_name FROM attendance a JOIN members m ON m.member_id = a.member_id';
        $args = [];
        if ($date !== '') {
            $sql .= ' WHERE a.attendance_date = ?';
            $args[] = $date;
        }
        $s = db()->prepare($sql . ' ORDER BY a.attendance_date DESC, a.check_in_time DESC LIMIT 200');
        $s->execute($args);
        return $s->fetchAll();
    }

    public static function exists(int $memberId, string $date, int $exceptId = 0): bool
    {
        $s = db()->prepare('SELECT 1 FROM attendance WHERE member_id = ? AND attendance_date = ? AND attendance_id <> ?');
        $s->execute([$memberId, $date, $exceptId]);
        return (bool)$s->fetchColumn();
    }
}
